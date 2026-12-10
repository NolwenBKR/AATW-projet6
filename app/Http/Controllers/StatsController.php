<?php
namespace App\Http\Controllers;

use App\Models\Scan;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class StatsController extends Controller
{
    private function filters(Request $request): array
    {
        $f = $request->validate(['qr_id'=>'nullable|integer','from'=>'nullable|date_format:Y-m-d','to'=>'nullable|date_format:Y-m-d|after_or_equal:from','country'=>'nullable|string|max:80','city'=>'nullable|string|max:80','ip'=>'nullable|string|max:45','granularity'=>'nullable|in:day,week,month','level'=>'nullable|in:country,city']);
        if (!empty($f['qr_id']) && !Scan::ownsQr(Auth::user(),$f['qr_id'])) abort(403);
        return $f;
    }
    private function base(array $f) { return Scan::forUser(Auth::user())->filter($f); }
    public function byPeriod(Request $request)
    {
        $f=$this->filters($request);
        $f['to']=$f['to']??now()->toDateString();
        $f['from']=$f['from']??\Illuminate\Support\Carbon::parse($f['to'])->subDays(29)->toDateString();
        $days=\Illuminate\Support\Carbon::parse($f['from'])->diffInDays(\Illuminate\Support\Carbon::parse($f['to']),false);
        if ($days<0 || $days>3660) throw ValidationException::withMessages(['from'=>'Choisissez une période valide de dix ans maximum.']);
        $g=$f['granularity']??'day';
        $format=match($g){'month'=>'%Y-%m','week'=>'%x-S%v',default=>'%Y-%m-%d'};
        $rows=$this->base($f)->valid()->selectRaw("DATE_FORMAT(scanned_at, '$format') as period, COUNT(*) as total")->groupBy('period')->orderBy('period')->get()->pluck('total','period');
        if ($g==='day') $data=collect(CarbonPeriod::create($f['from'],$f['to']))->map(fn($d)=>['period'=>$d->format('Y-m-d'),'total'=>(int)($rows[$d->format('Y-m-d')]??0)])->values();
        else $data=$rows->map(fn($t,$p)=>['period'=>$p,'total'=>(int)$t])->values();
        return response()->json($data);
    }
    public function byZone(Request $request)
    {
        $f=$this->filters($request); $col=($f['level']??'country')==='city'?'city':'country';
        return response()->json($this->base($f)->valid()->selectRaw("COALESCE($col, 'Inconnu') as zone, COUNT(*) as total")->groupBy('zone')->orderByDesc('total')->limit(10)->get());
    }
    public function summary(Request $request)
    {
        $f=$this->filters($request);
        return response()->json(['valides'=>$this->base($f)->where('bloque',false)->count(),'bloques'=>$this->base($f)->where('bloque',true)->count()]);
    }
}

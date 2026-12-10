# Règles de contribution

## Branches
- Ne jamais pousser directement sur `main` ni `develop`.
- Partir de `develop` : `git checkout develop && git pull && git checkout -b feature/<nom-court>`
- Exemples : `feature/auth`, `feature/qr-generation`, `feature/scan-tracking`, `fix/quota-bug`

## Commits
Format : `type: message court` (en français ou anglais, au présent)
- `feat:` nouvelle fonctionnalité
- `fix:` correction de bug
- `docs:` documentation
- `refactor:` réécriture sans changement de comportement

Exemple : `feat: ajout du compteur de scans`

## Pull requests
1. Pousser sa branche : `git push -u origin feature/<nom>`
2. Ouvrir une PR vers `develop` (**jamais vers `main`**), avec une description claire
3. Au moins 1 relecture (le chef de projet ou un autre membre) avant fusion
4. Mettre à jour sa branche depuis `develop` avant de fusionner en cas de conflit
5. `develop` est fusionnée dans `main` uniquement à chaque livrable

## Bonnes pratiques
- Ne jamais commiter `.env`, mots de passe ou clés API
- Commits petits et fréquents
- `git pull` avant de commencer à travailler
- Tester son code avant d'ouvrir une PR

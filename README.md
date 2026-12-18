# Consensus

*Consensus*: in latino, accordo.

Banner cookie per WordPress ospitato sul sito: [CookieConsent v3](https://github.com/orestbida/cookieconsent), Google Consent Mode v2, blocco degli script di terzi e registro anonimo dei consensi con statistiche.

Il codice è uguale per tutti i siti. Tutto ciò che è del cliente (testi, colori, pagine legali, regole) sta nel database del sito, in **Impostazioni › Consensus**, e gli aggiornamenti non lo toccano.

## Cosa fa
- Consenso predefinito negato (Consent Mode v2) stampato in `<head>` prima di GTM.
- Pulsanti Accetta e Rifiuta con lo stesso peso, anche su smartphone; preferenze per categoria (necessari, statistiche, pubblicità).
- Blocca fino al consenso gli script registrati con `wp_enqueue_script` (per handle) e quelli scritti a mano nell'HTML (per espressione regolare).
- Evento dataLayer `{prefisso}_update` con `{prefisso}_analytics` e `{prefisso}_marketing`.
- Registro anonimo (niente IP): scelta, categorie, revisione, lingua, tipo di dispositivo, pagina. Statistiche in **Strumenti** e widget in bacheca, con grafico dell'andamento, linea del tempo delle modifiche (registrata da sola) e confronto prima/dopo una modifica.
- Modalità off / test (solo amministratori) / live.
- Caricamento facoltativo di Google Tag Manager (campo GTM nelle impostazioni avanzate).
- Shortcode `[consensus_cookies]` per il link "Cookie" nel footer.

## Installazione su un sito nuovo
1. Scarica `consensus.zip` dall'ultima [release](../../releases/latest) e caricalo da Plugin › Aggiungi nuovo.
2. Attiva. Il banner parte **spento**.
3. Impostazioni › Consensus: lingue, pagine legali, colori. Oppure incolla il JSON esportato da un altro sito.
4. Modalità **test**, controlla da amministratore (banner, Rifiuta = nessun cookie `_ga`, Accetta = `_ga` presente), poi **live**.
5. Metti `[consensus_cookies]` nel footer.

## Pubblicare un aggiornamento
1. Alza la versione in `consensus.php` (intestazione `Version` e costante `CONSENSUS_VERSION`, uguali) e aggiorna `CHANGELOG.md`.
2. Commit e push su `main`.
3. L'Action vede la versione nuova, controlla versione e sintassi, crea il tag `vX.Y.Z` e la release con `consensus.zip`. Funzionano ancora anche il push di un tag o una release pubblicata a mano. Entro 12 ore i siti lo vedono in Bacheca › Aggiornamenti (subito con "Controlla aggiornamenti" nella riga del plugin).

Attenzione: ogni push su `main` con una versione nuova diventa subito un aggiornamento per tutti i siti.

Consiglio: aggiornamento automatico spento; prima un sito pilota, poi gli altri.

## Opzioni in wp-config.php
```php
define( 'CONSENSUS_DISABLE_UPDATES', true );   // non cercare aggiornamenti su GitHub
define( 'CONSENSUS_GITHUB_TOKEN', '...' );     // solo se il repository diventa privato
```

## Filtri
- `consensus_active` (bool): forza acceso/spento il banner su una richiesta.
- `consensus_litespeed_excludes` (array): stringhe da escludere da combinazione/rinvio JS in LiteSpeed.
- `consensus_legacy_tables` (array): nomi di tabelle di registri precedenti da poter importare.

## Licenze
Plugin: GPL-2.0-or-later. CookieConsent: MIT (`assets/cookieconsent-LICENSE.txt`). plugin-update-checker: MIT (`vendor/plugin-update-checker/license.txt`).

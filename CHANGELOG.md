# Changelog

## 1.1.0 · 2026-12-18
- Statistiche: **linea del tempo delle modifiche**. Si registrano da sole gli aggiornamenti del plugin che cambiano il banner e i salvataggi delle impostazioni che toccano il banner (testi, colori, layout, modalità, lingue, link, font, CSS, revisione); più salvataggi entro 30 minuti diventano una sola voce. Si aggiungono le note scritte a mano. Le voci automatiche si possono nascondere.
- Statistiche: **grafico dell'andamento** (per giorno, per settimana oltre i 3 mesi) con le modifiche come linee tratteggiate cliccabili.
- Statistiche: **confronto prima/dopo** una modifica: stessa durata prima e dopo (7, 14 o 28 giorni, o i giorni passati finora), all'ora esatta, con i filtri di dispositivo e lingua, margine di errore, verdetto e avviso se nelle finestre cadono altre modifiche.
- Widget in bacheca: ultima modifica con link al confronto.
- Al primo avvio della 1.1.0 si ricostruisce la 1.0.9 (Accetta a destra, 18/12/2026, ora approssimata) sui siti che registravano consensi da prima.

## 1.0.9 · 2026-12-18
- Accetta a destra e Rifiuta a sinistra, nel banner e nelle preferenze (su smartphone, nelle preferenze, i pulsanti restano impilati). Cambia solo l'ordine visivo: per la tastiera e i lettori di schermo l'ordine resta lo stesso.

## 1.0.8 · 2026-12-17
- Riaprono le preferenze anche i link rimasti da CookieYes (classe `cky-banner-element`), per i siti migrati.

## 1.0.7 · 2026-12-17
- Le preferenze si riaprono anche da un link con URL `#consensus-cookies` o con classe CSS `consensus-cookies`: serve per i menu di WordPress (footer), dove non si possono aggiungere attributi.

## 1.0.6 · 2026-12-17
- Tolto il pulsante tondo fisso in basso a sinistra per riaprire le preferenze (e la sua impostazione). Per cambiare scelta si usa il link «Cookie» nel footer: shortcode `[consensus_cookies]`, o un qualsiasi link con `data-cc="show-preferencesModal"`.

## 1.0.5 · 2026-12-17
- Rifiuta: stessa dimensione e stesso peso del testo di Accetta, colore neutro con bordo grigio sottile (prima era solo bordato, con il bordo del colore del testo), nel banner e nelle preferenze.

## 1.0.4 · 2026-12-15
- Correzione: mancava la cartella vendor/ di plugin-update-checker (Parsedown), e il controllo aggiornamenti andava in errore fatale. Da aggiornare a mano una volta caricando lo zip; dopo gli aggiornamenti arrivano da soli.

## 1.0.3 · 2026-12-15
- Il pulsante per riaprire le preferenze usa i colori del sito.

## 1.0.2 · 2026-12-15
- Sfondo sfocato sotto il banner solo se la pagina è bloccata (banner non bloccante: pagina nitida e usabile).

## 1.0.1 · 2026-12-15
- Le impostazioni si rileggono subito dopo un salvataggio o un'importazione nella stessa richiesta.

## 1.0.0 · 2026-12-15
- Prima versione generica (nome di lavoro DGB Consent), nata da "Abellaires Consent" 0.4.3 (banner su misura di abellaires.com).
- Testi, colori, font, URL legali, regole di blocco, cookie e prefisso dataLayer diventano impostazioni per sito (Impostazioni › Consensus). Nessun dato di un cliente nel codice.
- Testi predefiniti neutri in it, en, es, ca, fr, pt.
- Lingua da WPML, Polylang o lingua del sito.
- Esporta/importa la configurazione in JSON per copiarla tra siti.
- Importazione del registro da un banner su misura precedente (tabella `ab_consent_log` ecc.), senza toccare la tabella vecchia.
- Statistiche e widget in bacheca nella lingua dell'utente (it, ca, es, fr, en); le note sui cambi del banner diventano filtri prima/dopo.
- Caricamento facoltativo di Google Tag Manager subito dopo il consenso predefinito.
- Aggiornamenti da GitHub (plugin-update-checker 6) tramite l'allegato `consensus.zip` delle release.

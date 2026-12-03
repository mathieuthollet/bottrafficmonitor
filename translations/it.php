<?php
/**
 * 2007-2026 PrestaShop
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License (AFL 3.0)
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://opensource.org/licenses/afl-3.0.php
 * If you did not receive a copy of the license and are unable to
 * obtain it through the world-wide-web, please send an email
 * to license@prestashop.com so we can send you a copy immediately.
 *
 * @author    AWebVision
 * @copyright 2007-2026 PrestaShop
 * @license   http://opensource.org/licenses/afl-3.0.php Academic Free License (AFL 3.0)
 */

global $_MODULE;
$_MODULE = array();
$_MODULE['<{bottrafficmonitor}prestashop>alertmanager_ea36005ae3193f78522b318ad7346173'] = 'Picco di traffico di bot rilevato';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_dd4707587ba4507aa136adc20d835b09'] = 'Il registro è stato svuotato.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_777f9e90cf251ec077f633406368c632'] = 'Richiesta non valida.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_00d23a76e43b46dae9ec7aa9dcbebb32'] = 'Attivo';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_b9f5c797ebbf55adccdd8539a65a0241'] = 'Disattivato';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_c9cc8cce247e49bae79f15173ce97354'] = 'Salva';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_6351030f724f6f42fd11ec9aa6ee8c76'] = '403 Vietato';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_858d9ef3cff533a963578b1a8a8d4a62'] = '429 Troppe richieste';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_9cfa935d8c7fe1a7cf5df80abbdfdeb8'] = '410 Non più disponibile';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_10997e42239163bfd00b4657e60ea178'] = 'Connessione diretta (REMOTE_ADDR)';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_a268ac197425ca4da3200921c095adef'] = 'X-Forwarded-For (primo indirizzo)';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_0db377921f4ce762c62526131097968f'] = 'Generale';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_9db8cb60748ff60ebc579f5b7d0ddd79'] = 'Attiva monitoraggio e blocco';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_22319b0ab6a15f64692dfad311d14159'] = 'Conservazione del registro (giorni)';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_5a99ab4cc9e81461e7710db942cc2294'] = 'I vecchi registri vengono rimossi automaticamente.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_70116f7d69d91d050ce1ea6eb8a92acb'] = 'Origine dell’IP del visitatore';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_366d6c4188688adebe63d3ee76df8150'] = 'Dietro una CDN o un reverse proxy, seleziona l’header che contiene l’IP reale del visitatore, altrimenti la CDN stessa potrebbe essere bloccata. Usa solo un header che la tua CDN sovrascrive sempre, perché ogni altro valore può essere falsificato dai visitatori.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_21f81bea24221fde90eb15f38b40dca4'] = 'Risposta inviata ai visitatori bloccati';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_0a289f551402f1b0bba7f13be5d7fdc4'] = 'Codice di stato HTTP';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_8ceb8a9df8d8fb065af82896ba3f0680'] = 'Il codice 429 invia anche un header Retry-After. Il 410 indica ai motori di ricerca che la pagina non esiste più.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_4c2a8fe7eaf24721cc7a9f0175115bd4'] = 'Messaggio';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_b406cebacdfb384ff4412dfd3905ccdf'] = 'Testo semplice mostrato ai visitatori bloccati.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_dd07bd4d23034e8a915247aa35a6069b'] = 'Rispondere a robots.txt con Disallow';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_14bdc40dee6cb9d596070c22e8979430'] = 'I robot bloccati che richiedono robots.txt ricevono una regola che li invita a non scansionare più il negozio.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_f04d0a08061c3c884769730c87e4a056'] = 'Blocco automatico';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_898a5c8b8f7037d90859c12a3023d605'] = 'Numero massimo di richieste al minuto per IP';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_ca0342bde9ac5d44b86169201d19b6bd'] = 'Oltre questo limite l’IP viene bloccato temporaneamente. Inserisci 0 per disattivare.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_6a9f68d6206861c4b71de0f14c00ab8c'] = 'Durata del blocco automatico (minuti)';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_ada329fee97972c51f42b5ae5e26dc3d'] = 'Avvisi via e-mail';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_3b805a99e5e8ea46c8f11ca06d6213d7'] = 'Invia un avviso in caso di picco di traffico di bot';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_dcc9dd62827aeabdfde30261e6b85369'] = 'Soglia (visite di bot in 10 minuti)';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_5959cf158e76f7c6f27bff2917ee05b1'] = 'Destinatari';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_0b34a86f13587280f807c7762657051f'] = 'Separa gli indirizzi con virgole. Se vuoto, viene usata l’e-mail del negozio. Al massimo un avviso all’ora.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_eda016d71bfb90a34c108c92e30bd960'] = 'Conservazione, durata del blocco e soglia di avviso devono essere almeno 1.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_9e30be030f2f35f656257a46bba11238'] = 'Inserisci indirizzi e-mail validi.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_f38f5974cdc23279ffe6d203641a8bdf'] = 'Impostazioni aggiornate.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_4a9a170dbe8f4f54d80eb689d8cc31de'] = 'Questa regola bloccherebbe la tua stessa connessione, quindi non è stata aggiunta.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_c7187135ff8dbec76fb065eea86f87b5'] = 'Questa regola esiste già.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_578f76771e60bbab91aac79cd101948c'] = 'La regola è stata aggiunta.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_ce0fb6f790fd3f0e6cbb1955b69249cf'] = 'Inserisci un indirizzo IP, un intervallo CIDR (192.168.0.0/24) o un intervallo di IP (192.168.0.1-192.168.0.50) valido.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_e601e899583772b639008b749e4396bf'] = 'Inserisci un’espressione regolare valida.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_4d29e0551cfdc8556118354712a3e91f'] = 'Inserisci un pattern User-Agent.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_aab465f3ad06a9e0678d250708477861'] = 'La regola non esiste.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_8626127673fccc7cab9cd72950e7a3da'] = 'Questa regola bloccherebbe la tua stessa connessione, quindi non è stata attivata.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_6e6041f1072e048c5652d2e507a446fa'] = 'La regola è stata attivata.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_8dedee20c9d5581cc5a3820c97d357d5'] = 'La regola è stata disattivata.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_25107d03b2072f5e45194942cb7a11f2'] = 'La regola è stata eliminata.';
$_MODULE['<{bottrafficmonitor}prestashop>installer_652122103181aa2752efaecab300edf0'] = 'Accesso negato.';
$_MODULE['<{bottrafficmonitor}prestashop>bottrafficmonitor_1897cf430b0d5127ead2a0a2cd9c34c8'] = 'Monitor del traffico bot e blocco IP / User-Agent';
$_MODULE['<{bottrafficmonitor}prestashop>bottrafficmonitor_9e3b3414d250f1fd0b159ecdffc67f5f'] = 'Monitora il traffico dei bot e blocca i bot indesiderati per indirizzo IP o User-Agent in PrestaShop.';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_d7e637a6e9ff116de2fa89551240a94d'] = 'Visite';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_0f35d4ea0d5a6cf7b3dadc843b5274ec'] = 'Richieste bloccate';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_06df33001c1d7187fdd81ea1f5b277aa'] = 'Azioni';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_4ecc0d90eec1cea3e9db96583a1bb9c2'] = 'Bloccato';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_286a685e2b5d3a078b23c0e47823e794'] = 'Vuoi davvero bloccarlo?';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_e1e4c8c9ccd9fc39c391da4bcd093fb2'] = 'Blocca';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_cbc00abf17e6c57a5792cc25f6bb1d16'] = 'Nessuna visita bot registrata.';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_2938c7f7e560ed972f8a4f68e80ff834'] = 'Dashboard';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_44fdec47036f482b68b748f9d786801b'] = 'giorni';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_00ca35ad66f59554c98c7156e5afd9fc'] = 'Richieste front-office';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_640a14b9feed9270f78a808db48ec884'] = 'Visite di bot registrate';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_b368a81bc8fd366e85bdb2ea662db1c0'] = 'Quota di traffico di bot';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_e2bf269ae0a82f679ddb4049beb3efa2'] = 'Visite di bot al giorno';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_495ede3d060199c507c8708600b51784'] = 'Rilevato';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_9dc97a21093efd0fb85a102b4b5522bd'] = 'Indirizzi IP principali';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_75ba8d70e3692ba200f0e0df37b4d2ae'] = 'Indirizzo IP';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_01ddc26eef58e302ce79f30d6bcac77b'] = 'User-Agent principali';
$_MODULE['<{bottrafficmonitor}prestashop>detection_e609cc0aaa69842444dae1448596c8fe'] = 'Come vengono rilevati i bot';
$_MODULE['<{bottrafficmonitor}prestashop>detection_04faa5e52f0417a51e709b0785980e29'] = 'A ogni richiesta di pagina nel front-office, il modulo legge l’indirizzo IP del visitatore e l’header User-Agent inviato dal browser o dal robot.';
$_MODULE['<{bottrafficmonitor}prestashop>detection_d2666167e445a9528eb3e7a06ebabd36'] = 'Lo User-Agent viene confrontato, senza distinguere maiuscole e minuscole, con le parole chiave elencate di seguito. Se ne contiene almeno una, la visita è considerata una visita di bot e registrata nei log (data, IP, metodo, URL e User-Agent).';
$_MODULE['<{bottrafficmonitor}prestashop>detection_b7986ae193f74d817738fbf5ee1c6168'] = 'Indipendentemente dal rilevamento, ogni richiesta viene verificata rispetto alle tue regole. Un indirizzo IP in whitelist non viene mai bloccato. Altrimenti il visitatore viene bloccato se il suo indirizzo IP corrisponde a una regola di blocco (indirizzo esatto, intervallo CIDR o intervallo di IP) o se il suo User-Agent corrisponde a una regola di blocco (testo o espressione regolare), a meno che corrisponda uno User-Agent in whitelist.';
$_MODULE['<{bottrafficmonitor}prestashop>detection_53e3c425e3093d16c9656b0a44a3ae79'] = 'Le richieste bloccate vengono registrate anche se lo User-Agent non contiene parole chiave e vengono conteggiate per ogni regola. Le regole possono avere una data di scadenza.';
$_MODULE['<{bottrafficmonitor}prestashop>detection_88aba145e46bf325be4580c73c1321df'] = 'Se è configurato un numero massimo di richieste al minuto, un IP che lo supera viene bloccato temporaneamente da una regola automatica.';
$_MODULE['<{bottrafficmonitor}prestashop>detection_036185ff6d713f78e1a08e57f1042e18'] = 'Quando il numero di visite di bot in 10 minuti supera la soglia configurata, viene inviato un avviso via e-mail (al massimo una volta all’ora).';
$_MODULE['<{bottrafficmonitor}prestashop>detection_90404363265f6b922dbd1051ccc6204a'] = 'Parole chiave cercate nello User-Agent';
$_MODULE['<{bottrafficmonitor}prestashop>detection_7dadd2a40e4e22f3f642fc1895343e08'] = 'Da sapere';
$_MODULE['<{bottrafficmonitor}prestashop>detection_eb1ff9e3e516cb4bf1b7ff693e464344'] = 'Il rilevamento si basa sullo User-Agent, che può essere falsificato: un robot malevolo può fingersi un normale browser. Usa il raggruppamento per indirizzo IP per individuare comportamenti sospetti.';
$_MODULE['<{bottrafficmonitor}prestashop>detection_7a829d920cd53257acf254073064589a'] = 'Anche i robot utili, come i crawler dei motori di ricerca, vengono rilevati e registrati. Non bloccarli a meno che tu non voglia sparire dai risultati di ricerca.';
$_MODULE['<{bottrafficmonitor}prestashop>detection_e0b17fa1c6fa1875d6935e9e1db3d45c'] = 'Le richieste senza alcuno User-Agent non sono considerate bot.';
$_MODULE['<{bottrafficmonitor}prestashop>detection_01e57ed34549b7985c7469fb17e24693'] = 'Gli User-Agent in whitelist proteggono solo dalle regole User-Agent, perché uno User-Agent può essere falsificato. Usa la whitelist di IP per gli indirizzi attendibili.';
$_MODULE['<{bottrafficmonitor}prestashop>detection_91dcfcbd5ff3742aed056eb73d91beeb'] = 'Vengono monitorate solo le pagine del front-office, non il back-office.';
$_MODULE['<{bottrafficmonitor}prestashop>detection_28108eae4ee270b41c315066ebd544f7'] = 'Una regola User-Agent blocca ogni User-Agent che contiene il testo.';
$_MODULE['<{bottrafficmonitor}prestashop>logs_4ecc0d90eec1cea3e9db96583a1bb9c2'] = 'Bloccato';
$_MODULE['<{bottrafficmonitor}prestashop>logs_286a685e2b5d3a078b23c0e47823e794'] = 'Vuoi davvero bloccarlo?';
$_MODULE['<{bottrafficmonitor}prestashop>logs_104505eb540a95706294492b2c54463f'] = 'Blocca IP';
$_MODULE['<{bottrafficmonitor}prestashop>logs_46372177d39d0f56f8402008594e2eb3'] = 'Blocca User-Agent';
$_MODULE['<{bottrafficmonitor}prestashop>logs_2c92322e8584161d4ded572db3e2e6dc'] = 'Registro visite bot';
$_MODULE['<{bottrafficmonitor}prestashop>logs_4cb572e1ffd611645523704012997981'] = 'Log grezzi';
$_MODULE['<{bottrafficmonitor}prestashop>logs_a98c3299bec38d7dbe572fb0d013578d'] = 'Raggruppati per indirizzo IP';
$_MODULE['<{bottrafficmonitor}prestashop>logs_c7a0c466fa06e7d85d128e8058d82a8d'] = 'Raggruppati per User-Agent';
$_MODULE['<{bottrafficmonitor}prestashop>logs_3bbbd2f22efcaeff0909c6525bdd873c'] = 'Eliminare tutti i registri?';
$_MODULE['<{bottrafficmonitor}prestashop>logs_ce98e286e5d4b5e3794d676901633de4'] = 'Cancella registri';
$_MODULE['<{bottrafficmonitor}prestashop>logs_44749712dbec183e983dcd78a7736c41'] = 'Data';
$_MODULE['<{bottrafficmonitor}prestashop>logs_75ba8d70e3692ba200f0e0df37b4d2ae'] = 'Indirizzo IP';
$_MODULE['<{bottrafficmonitor}prestashop>logs_4c3880bb027f159e801041b1021e88e8'] = 'Metodo';
$_MODULE['<{bottrafficmonitor}prestashop>logs_e6b391a8d2c4d45902a23a8b6585703d'] = 'URL';
$_MODULE['<{bottrafficmonitor}prestashop>logs_ec53a8c4f07baed5d8825072c89799be'] = 'Stato';
$_MODULE['<{bottrafficmonitor}prestashop>logs_d7e637a6e9ff116de2fa89551240a94d'] = 'Visite';
$_MODULE['<{bottrafficmonitor}prestashop>logs_0f35d4ea0d5a6cf7b3dadc843b5274ec'] = 'Richieste bloccate';
$_MODULE['<{bottrafficmonitor}prestashop>logs_11a0160757ee20915061bc9ce6b3c7d7'] = 'User-Agent';
$_MODULE['<{bottrafficmonitor}prestashop>logs_fc206df990a7be7634b905267f01ad00'] = 'Prima visita';
$_MODULE['<{bottrafficmonitor}prestashop>logs_5e5914912e8d2f2765525840acf98bea'] = 'Ultima visita';
$_MODULE['<{bottrafficmonitor}prestashop>logs_1d9e509ddb93a176b7d369a91ad7deaf'] = 'Indirizzi IP';
$_MODULE['<{bottrafficmonitor}prestashop>logs_06df33001c1d7187fdd81ea1f5b277aa'] = 'Azioni';
$_MODULE['<{bottrafficmonitor}prestashop>logs_cbc00abf17e6c57a5792cc25f6bb1d16'] = 'Nessuna visita bot registrata.';
$_MODULE['<{bottrafficmonitor}prestashop>logs_495ede3d060199c507c8708600b51784'] = 'Rilevato';
$_MODULE['<{bottrafficmonitor}prestashop>logs_dd1f775e443ff3b9a89270713580a51b'] = 'Precedente';
$_MODULE['<{bottrafficmonitor}prestashop>logs_193cfc9be3b995831c6af2fea6650e60'] = 'Pagina';
$_MODULE['<{bottrafficmonitor}prestashop>logs_10ac3d04253ef7e1ddc73e6091c0cd55'] = 'Successivo';
$_MODULE['<{bottrafficmonitor}prestashop>rules-list_0070ccbd8ac556135c7df65ca2dc7b64'] = 'Regole di blocco';
$_MODULE['<{bottrafficmonitor}prestashop>rules-list_778f0a4cbdc7e22f17964daa6ebee02a'] = 'Whitelist';
$_MODULE['<{bottrafficmonitor}prestashop>rules-list_f443380dd27860561db9d2f041d798c7'] = 'Nessuna regola definita.';
$_MODULE['<{bottrafficmonitor}prestashop>rules-list_a1fa27779242b4902f7ae3bdd5c6d508'] = 'Tipo';
$_MODULE['<{bottrafficmonitor}prestashop>rules-list_689202409e48743b914713f96d93947c'] = 'Valore';
$_MODULE['<{bottrafficmonitor}prestashop>rules-list_ec53a8c4f07baed5d8825072c89799be'] = 'Stato';
$_MODULE['<{bottrafficmonitor}prestashop>rules-list_cfc36842a01da69c484ffdcc6782f437'] = 'Scade';
$_MODULE['<{bottrafficmonitor}prestashop>rules-list_0f35d4ea0d5a6cf7b3dadc843b5274ec'] = 'Richieste bloccate';
$_MODULE['<{bottrafficmonitor}prestashop>rules-list_150396d4a5e5f040fdea911f80bb88f5'] = 'Ultimo blocco';
$_MODULE['<{bottrafficmonitor}prestashop>rules-list_06df33001c1d7187fdd81ea1f5b277aa'] = 'Azioni';
$_MODULE['<{bottrafficmonitor}prestashop>rules-list_87ba2ecc8b6915e8bd6f5089918229fd'] = 'Intervallo';
$_MODULE['<{bottrafficmonitor}prestashop>rules-list_d67bbcea2a24d106bd77e14978b44691'] = 'Suggerita';
$_MODULE['<{bottrafficmonitor}prestashop>rules-list_086247a9b57fde6eefee2a0c4752242d'] = 'Automatica';
$_MODULE['<{bottrafficmonitor}prestashop>rules-list_4d3d769b812b6faa6b76e1a8abaece2d'] = 'Attiva';
$_MODULE['<{bottrafficmonitor}prestashop>rules-list_24fe48030f7d3097d5882535b04c3fa8'] = 'Scaduta';
$_MODULE['<{bottrafficmonitor}prestashop>rules-list_3cab03c00dbd11bc3569afa0748013f0'] = 'Inattiva';
$_MODULE['<{bottrafficmonitor}prestashop>rules-list_bcfaccebf745acfd5e75351095a5394a'] = 'Disattiva';
$_MODULE['<{bottrafficmonitor}prestashop>rules-list_2faec1f9f8cc7f8f40d521c4dd574f49'] = 'Attiva';
$_MODULE['<{bottrafficmonitor}prestashop>rules-list_f2a6c498fb90ee345d997f888fce3b18'] = 'Elimina';
$_MODULE['<{bottrafficmonitor}prestashop>rules-list_1d8120ef74e4c384687340e2e8c9577d'] = 'Vuoi davvero eliminare questa regola?';
$_MODULE['<{bottrafficmonitor}prestashop>rules_3486b552bbe469ea3a12fa88c73f38c1'] = 'I visitatori bloccati ricevono la risposta di errore configurata. Gli indirizzi IP in whitelist non vengono mai bloccati. Gli User-Agent in whitelist non vengono mai bloccati da una regola User-Agent. Puoi anche aggiungere regole direttamente dai log.';
$_MODULE['<{bottrafficmonitor}prestashop>rules_4ea91c1dc65f57d462cc76dfbbf18007'] = 'Sono fornite regole suggerite (whitelist, crawler SEO, scraper di IA, strumenti di attacco) ma inattive: attiva solo quelle che desideri.';
$_MODULE['<{bottrafficmonitor}prestashop>rules_dd593f8a542ab628cbba98c709255e60'] = 'Aggiungi una regola';
$_MODULE['<{bottrafficmonitor}prestashop>rules_e1e4c8c9ccd9fc39c391da4bcd093fb2'] = 'Blocca';
$_MODULE['<{bottrafficmonitor}prestashop>rules_778f0a4cbdc7e22f17964daa6ebee02a'] = 'Whitelist';
$_MODULE['<{bottrafficmonitor}prestashop>rules_96d7704097ff742883f7f94b0d071a26'] = 'Indirizzo IP, CIDR o intervallo';
$_MODULE['<{bottrafficmonitor}prestashop>rules_5ff2e3094fe5f89e7595972ffa10f6f0'] = '203.0.113.5, 203.0.113.0/24 o 203.0.113.1-203.0.113.50';
$_MODULE['<{bottrafficmonitor}prestashop>rules_c8de03ddb0f2e4f391f278367caec2c0'] = 'Testo contenuto nello User-Agent, ad esempio AhrefsBot';
$_MODULE['<{bottrafficmonitor}prestashop>rules_d39d159699ac822284ecf397a2e8bc1e'] = 'Espressione regolare (User-Agent)';
$_MODULE['<{bottrafficmonitor}prestashop>rules_23adaa457573eeb089c33214c90d3013'] = 'Permanente';
$_MODULE['<{bottrafficmonitor}prestashop>rules_72ab9d0304d3e84c6aa2dd15eda282f2'] = '1 ora';
$_MODULE['<{bottrafficmonitor}prestashop>rules_e1f57d0c474bedaae9c88fad138dcfd0'] = '24 ore';
$_MODULE['<{bottrafficmonitor}prestashop>rules_cb8f14fd3a41cfe1236a3c6b90077ca0'] = '7 giorni';
$_MODULE['<{bottrafficmonitor}prestashop>rules_947d8520f04473da621f2718138f3bc6'] = '30 giorni';
$_MODULE['<{bottrafficmonitor}prestashop>rules_ec211f7c20af43e742bf2570c3cb84f9'] = 'Aggiungi';
$_MODULE['<{bottrafficmonitor}prestashop>support_db5eb84117d06047c97c9a0191b5fffe'] = 'Assistenza';
$_MODULE['<{bottrafficmonitor}prestashop>support_3b4c370650c5beb3a01b55889fe1159f'] = 'Per domande, segnalazioni di bug o suggerimenti sul modulo, contattaci:';
$_MODULE['<{bottrafficmonitor}prestashop>support_0bbe96b77794720af4a2b0371a980330'] = 'Contatta AWebVision';
$_MODULE['<{bottrafficmonitor}prestashop>tabs_2938c7f7e560ed972f8a4f68e80ff834'] = 'Dashboard';
$_MODULE['<{bottrafficmonitor}prestashop>tabs_2c92322e8584161d4ded572db3e2e6dc'] = 'Log delle visite dei bot';
$_MODULE['<{bottrafficmonitor}prestashop>tabs_0070ccbd8ac556135c7df65ca2dc7b64'] = 'Regole di blocco';
$_MODULE['<{bottrafficmonitor}prestashop>tabs_f4f70727dc34561dfde1a3c529b6205c'] = 'Impostazioni';
$_MODULE['<{bottrafficmonitor}prestashop>tabs_e609cc0aaa69842444dae1448596c8fe'] = 'Come vengono rilevati i bot';
$_MODULE['<{bottrafficmonitor}prestashop>tabs_fd0119c2a5fc18aa64887b5b7ab41c19'] = 'Si è verificato un errore, riprova.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_a0a13c5f3f89ee186587792fa9b19f24'] = 'Inserisci filtri validi e controlla il periodo.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_ba8748f0354aa75b4bc2093a1759c79d'] = 'Impossibile caricare i registri.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_e2f67719c47f481277889383082ebb88'] = 'Impossibile esportare i registri.';
$_MODULE['<{bottrafficmonitor}prestashop>logs_5da618e8e4b89c66fe86e32cdafde142'] = 'Dal';
$_MODULE['<{bottrafficmonitor}prestashop>logs_e12167aa0a7698e6ebc92b4ce3909b53'] = 'Al';
$_MODULE['<{bottrafficmonitor}prestashop>logs_b1c94ca2fbc3e78fc30069c8d0f01680'] = 'Tutti';
$_MODULE['<{bottrafficmonitor}prestashop>logs_2e6a0867c3394acb0c3fa025a1517ddf'] = 'ID regola';
$_MODULE['<{bottrafficmonitor}prestashop>logs_d7778d0c64b6ba21494c97f77a66885a'] = 'Filtra';
$_MODULE['<{bottrafficmonitor}prestashop>logs_526d688f37a86d3c3f27d0c5016eb71d'] = 'Reimposta';
$_MODULE['<{bottrafficmonitor}prestashop>logs_c04f1e4841a6af78088d6ccf6f3a8a76'] = 'Esporta CSV';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_0abb91a13c6388112e682e2a97abb20a'] = 'Soglia per IP o User-Agent (richieste registrate in 10 minuti)';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_9c08a1bc6be7b96cba47d64fbae05e64'] = 'Si contano le visite dei bot rilevati e le richieste bloccate. L’analisi viene eseguita al massimo una volta al minuto quando viene registrato traffico.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_30f5d86c785080078305a499b6603d0b'] = 'Separa gli indirizzi con virgole. Se vuoto, viene usata l’e-mail del negozio. Ogni IP o User-Agent riceve al massimo un avviso per ora.';
$_MODULE['<{bottrafficmonitor}prestashop>detection_608d00cc0c3891f03edcafe13c7bd207'] = 'Quando un IP o User-Agent raggiunge la soglia di richieste registrate in 10 minuti, viene inviato un avviso e-mail. Ogni IP o User-Agent riceve al massimo un avviso per ora.';
$_MODULE['<{bottrafficmonitor}prestashop>configurationpage_b264c5ddf76b90a352f8474704e552f9'] = 'Impossibile caricare le statistiche della dashboard.';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_314b6fc6223d17620f86d6230ba8789d'] = 'Per minuto';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_85b4422b02db83378011d0a346114e73'] = 'Per ora';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_250fa80295048fdd6881529508c2b782'] = 'Per giorno';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_0798438e3f8ede420dfcaed60c1e15a2'] = 'Per mese';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_fe7f7ae9cf10166bd3511481298f4070'] = 'Ultimi 60 minuti, incluso il minuto corrente.';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_6ea670b205b8bbc4a421cb865bc39cd6'] = 'Ultime 24 ore, inclusa quella corrente.';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_8712f47308cd3ff719348b3d7933c429'] = 'Ultimi 12 mesi, incluso il mese corrente.';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_d162d3011f0dc5f65dcfb0f42f95345c'] = 'I dati sono limitati dal periodo di conservazione dei registri configurato (giorni):';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_3b7a347a7715cde56c479eacdfff4236'] = 'Il totale delle richieste e la quota di traffico bot sono disponibili solo per giorno o mese.';
$_MODULE['<{bottrafficmonitor}prestashop>dashboard_cc4f763003d3d651e9b6de91c4db7744'] = 'Visite dei bot';

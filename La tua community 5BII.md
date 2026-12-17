**La tua community**

L'obiettivo del progetto è creare una serie di pagine PHP con uno scopo comune riguardante un argomento di vostro interesse, al fine di dimostrare le vostre competenze in PHP e SQL. L'esercizio è suddiviso in moduli da sviluppare in modo sequenziale. Ogni modulo sarà accompagnato da un esempio della community di condivisione di ricette.

**Modulo 1: Inizio**  
Creare la prima pagina di landing nella quale saranno presenti le informazioni prelevate da una tabella SQL. Le informazioni dovranno essere organizzate in modo che possano essere visualizzate una sotto l'altra in forma tabellare.  
*Esempio:*  
*Desidero che gli utenti possano visualizzare le ricette presenti nel sito. Ogni ricetta dovrebbe almeno contenere il nome, gli ingredienti e le istruzioni. Per conservare le informazioni sulle ricette, vorrei utilizzare una tabella SQL. Questa tabella dovrebbe contenere i dati delle ricette e dovrebbe essere letto dal sito per visualizzare le informazioni sulle ricette.*

**Modulo 2: Aggiungere elementi**  
Creare la pagina per l'inserimento delle informazioni che compariranno sulla pagina di landing. In questa pagina, inserire un form in cui è possibile inserire i vari dati. Aggiungere anche una barra di navigazione orizzontale posta in cima al sito, tramite la quale si possa cambiare tra la pagina di landing e quella di inserimento.   
*Esempio:*  
*Vorrei che ci fosse una pagina dedicata all'inserimento delle ricette nel sito, fornendo il nome, gli ingredienti e le istruzioni all'interno di un form apposito. Una volta premuto "Invia", la nuova ricetta verrà salvata nella tabella SQL e visualizzata sulla pagina di landing.*

**Modulo 3: Eliminazione degli elementi**  
Creare una pagina dedicata all’eliminazione degli elementi, accessibile tramite un pulsante nella pagina di inserimento. La pagina mostrerà tutti gli elementi presenti nella tabella SQL, ciascuno affiancato da un pulsante per eliminarlo. Prima di procedere con l’eliminazione dal database, richiedere una conferma.  
*Esempio:*  
*Vorrei poter eliminare le ricette presenti nella community. Nella pagina di inserimento troverò un pulsante “Elimina elementi”, che mi porterà all’elenco delle ricette. Accanto a ciascuna sarà presente un pulsante “Elimina”: dopo aver confermato l’operazione, la ricetta verrà rimossa dalla tabella SQL e non sarà più visibile nella pagina di landing.*

**Modulo 4: Modifica degli elementi**  
Creare una pagina dedicata alla modifica degli elementi già presenti nel database. Dopo aver selezionato un elemento, dovrà essere visualizzato un form precompilato con i dati attuali, nel quale sarà possibile modificarli e salvare i cambiamenti nella tabella SQL. È possibile mantenere separate le pagine di modifica ed eliminazione oppure riunire le due funzionalità in un’unica pagina di gestione, con i rispettivi pulsanti accanto a ogni elemento. I dati scambiati tra il database e le pagine PHP dovranno essere gestiti attraverso oggetti di una classe coerente con il tema scelto.  
*Esempio:*  
*Vorrei poter aggiornare le ricette presenti nella community. Selezionando il pulsante “Modifica” accanto a una ricetta, accederò a un form contenente il nome, gli ingredienti e le istruzioni già memorizzati. Potrò correggere questi dati e premere “Salva” per aggiornare la ricetta nella tabella SQL. I dati della ricetta saranno rappresentati nel codice PHP attraverso un oggetto della classe “Ricetta”. Le modifiche saranno visibili anche nella pagina di landing.*

**Modulo 5: Login e registrazione**  
Creare le pagine di registrazione e di login, collegate tra loro e accessibili dalla barra di navigazione. Durante la registrazione, richiedere un nome utente univoco e una password, salvando i dati in una tabella SQL dedicata agli utenti. Il login dovrà verificare le credenziali inserite e, se corrette, avviare una sessione PHP per mantenere l’autenticazione durante la navigazione. Aggiungere anche la possibilità di effettuare il logout. La pagina di landing resterà accessibile a tutti, mentre l’accesso alle pagine di inserimento, modifica ed eliminazione sarà consentito solo dopo il login. In caso contrario, reindirizzare alla pagina di accesso. La memorizzazione e la verifica delle password dovranno seguire le indicazioni del modulo successivo.  
*Esempio:*  
*Vorrei che fosse possibile registrarsi alla community di ricette scegliendo un nome utente e una password. Dopo aver effettuato il login, potrò accedere alle pagine per inserire, modificare ed eliminare le ricette, senza dover ripetere l’accesso a ogni cambio di pagina. Nella barra di navigazione sarà disponibile il comando “Logout” per terminare la sessione. Chi non ha effettuato l’accesso potrà consultare le ricette, ma dovrà autenticarsi per accedere alle funzionalità di gestione.*

**Modulo 6: Hashing delle password**  
Gestire le password evitando di salvarle in chiaro nel database. Durante la registrazione, utilizzare la funzione PHP `password_hash()` con `PASSWORD_DEFAULT` e memorizzare nella tabella degli utenti soltanto l’hash ottenuto. Durante il login, utilizzare `password_verify()` per confrontare la password inserita con l’hash memorizzato. L’hashing non è una cifratura reversibile: per verificare la password non occorre recuperare quella originale né generare un nuovo hash da confrontare direttamente con quello salvato.  
*Esempio:*  
*Vorrei che le password degli iscritti alla community fossero protette. Quando mi registro, il sito dovrà trasformare la mia password in un hash e salvare soltanto quest’ultimo nella tabella SQL. Quando effettuerò il login, il sistema controllerà che la password inserita corrisponda all’hash memorizzato, consentendo l’accesso soltanto se la verifica avrà esito positivo.*

**Modulo 7: Associazione degli elementi agli utenti**  
Associare ogni elemento all’utente che lo ha inserito, aggiungendo alla relativa tabella SQL una chiave esterna verso la tabella degli utenti. Durante l’inserimento, ricavare l’identificativo dell’autore dalla sessione PHP, senza richiederlo nel form. Nella pagina di landing, mostrare anche il nome dell’autore accanto a ciascun elemento. Aggiornare le funzionalità di modifica ed eliminazione affinché ciascun utente possa intervenire soltanto sui propri elementi. I relativi pulsanti dovranno essere disponibili solo per l’autore e il codice PHP dovrà verificare questa condizione prima di eseguire qualsiasi modifica o eliminazione, anche in caso di accesso diretto alla pagina o di alterazione dei dati della richiesta.  
*Esempio:*  
*Vorrei che ogni ricetta fosse associata automaticamente alla persona che l’ha inserita e che il suo nome fosse visibile nella pagina di landing. Dopo aver effettuato il login, potrò aggiungere nuove ricette e modificare o eliminare soltanto quelle pubblicate da me. Continuerò a vedere le ricette degli altri iscritti, ma non potrò modificarle o cancellarle, nemmeno tentando di accedere direttamente alle relative pagine.*  

Modulo 8: Classi e Oggetti
Realizzare una Classe che rappresenta l’informazione salvata nella tabella SQL. Questo prevede degli attributi per i vari record e dei metodi per elaborare le informazioni. Inoltre ci deve essere un costruttore che preso: in input l’elemento dell’array associativo restituito dalla Query; realizzi l’oggetto della classe. 
Esempio:
Vorrei che ci fosse una classe Ricetta che prende in input gli elementi presenti del Database. Questo servirà per visualizzare le informazioni e per realizzare aggiornamenti e cancellazione degli elementi. 

Modulo 9: Valutazione dei post
Aggiungere a ciascun post due pulsanti, “Pollice su” e “Pollice giù”, attraverso i quali gli utenti autenticati potranno esprimere una valutazione positiva o negativa. Ogni utente potrà inserire una sola valutazione per post: selezionando il voto opposto aggiornerà quello precedente, mentre selezionando nuovamente lo stesso voto lo rimuoverà. Le valutazioni dovranno essere salvate in una tabella SQL, associando ciascun voto al post e all’utente che lo ha espresso. Accanto a ogni post, mostrare a tutti il totale dei voti positivi e negativi ed evidenziare, per l’utente collegato, l’eventuale voto già assegnato. Il codice PHP dovrà verificare l’autenticazione e impedire l’inserimento di valutazioni duplicate.
Esempio:
Vorrei poter esprimere un giudizio sulle ricette della community attraverso un pollice su o un pollice giù. Dopo aver effettuato il login, potrò votare una ricetta e vedere evidenziata la mia scelta. Se cambio idea, potrò passare dal voto positivo a quello negativo oppure annullare il voto premendo nuovamente lo stesso pulsante. Accanto alla ricetta saranno sempre visibili il numero dei pollici su e quello dei pollici giù ricevuti.

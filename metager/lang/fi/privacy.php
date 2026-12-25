<?php
return [
    'title' => 'tietosuojakäytäntö',
    'introduction' => 'Suurimman mahdollisen avoimuuden vuoksi listaamme, mitä tietoja keräämme sinusta ja miten käytämme niitä. Tietojesi suojaaminen on meille tärkeää, ja sen pitäisi olla tärkeää myös sinulle. <strong>Ole hyvä ja lue tämä lausunto huolellisesti; se on sinun etusi mukaista.</strong>',
    'principles' => [
        'title' => 'Periaatteet',
        'description' => 'Voittoa tavoittelemattomana yhdistyksenä olemme sitoutuneet tiedon vapaaseen saatavuuteen. Koska tiedämme, että vapaa tutkimus ei sovi yhteen massavalvonnan kanssa, suhtaudumme erittäin vakavasti myös tietosuojaan. Olemme aina käsitelleet vain sellaisia tietoja, jotka ovat ehdottoman välttämättömiä palveluidemme toiminnan kannalta. Tietosuoja on aina standardimme. Emme harjoita profilointia eli käyttäjäprofiilien automaattista luomista.',
    ],
    'contexts' => [
        'contact' => [
            'title' => 'Yhteydenotto sähköpostitse',
            'description' => 'Kun kirjoitat johonkin <a href=":link_contact">yhteystietosivumme</a> osoitteista, käsittelemme sähköpostisi tikettijärjestelmässämme. Tällöin syntyy seuraavia tietoja:',
            'contact' => 'Säilytetään sähköpostiesi ja niiden liitteiden kanssa 3 kuukautta asiasi päättymisen jälkeen.',
        ],
        'title' => 'Saapuvat tiedot asiayhteyden mukaan',
        'metager' => [
            'title' => 'MetaGer-verkkohakukoneen käyttö',
            'description' => 'Kun käytät verkkohakukonettamme MetaGeriä sen verkkolomakkeen tai OpenSearch-käyttöliittymän kautta, syntyy seuraavia tietoja:',
            'query' => 'Metahakuun kuuluu olennaisena osana se, että hakukysely välitetään yhteistyökumppaneillemme hakutulosten saamiseksi tulossivulle. Saadut tulokset, hakusana mukaan lukien, säilytetään näytettävänä muutaman tunnin ajan.',
            'preferences' => 'Käytämme näitä tietoja (esim. kieliasetuksia) vastataksemme vastaavaan hakukyselyyn. Säilytämme osan näistä tiedoista ei-henkilökohtaisesti tilastollisia tarkoituksia varten.',
            'suggest' => 'Jos hakuehdotukset on otettu käyttöön selaimesi osoitepalkissa (valinnainen), meidän on tallennettava ehdotusten asetukset palvelimellemme. Avain on IP-osoitteestasi, käyttäjäagentistasi ja selaimesi accept-language-otsakkeesta koostuva merkkijono, joka on sha1-hashed. Jos asetus on poistettu käytöstä (oletus), mitään ei tallenneta.',
        ],
        'donate' => [
            'title' => 'Lahjoituslomakkeen käyttö',
            'description' => 'Seuraavat lahjoituslomakkeella toimitetut tiedot säilytetään 2 kuukautta käsittelyä varten:',
            'contact' => 'Käytämme näitä tietoja ainoastaan mahdollisiin kyselyihin emmekä missään tapauksessa luovuta niitä kolmansille osapuolille.',
            'payment' => 'Maksutietoja käytetään vain lahjoituksen käsittelyyn, eikä niitä missään tapauksessa luovuteta kolmansille osapuolille. Verosyistä meidän on säilytettävä ja siksi tallennettava nämä tiedot 10 vuoden ajan. Sen jälkeen ne poistetaan automaattisesti, eikä niitä käsitellä enää muutenkaan.',
            'message' => 'Tähän kirjoittamasi viesti välitetään meille ja otetaan huomioon lahjoitustasi käsiteltäessä.',
        ],
        'key' => [
            'title' => 'Kassalle MetaGer avain',
            'contact' => 'Käytämme näitä tietoja ainoastaan mahdollisiin kyselyihin tai laskutukseen emmekä missään tapauksessa luovuta niitä kolmansille osapuolille.',
            'payment' => 'Maksutietoja käytetään vain lahjoituksen käsittelyyn, eikä niitä missään tapauksessa luovuteta kolmansille osapuolille. Verosyistä meidän on säilytettävä ja siksi tallennettava nämä tiedot 10 vuoden ajan. Sen jälkeen ne poistetaan automaattisesti, eikä niitä käsitellä enää muutenkaan.',
        ],
        'suma' => [
            'title' => 'Verkkosivuston <a href="https://suma-ev.de">suma-ev.de käyttö</a>',
            'description' => 'Kun vierailet verkkotunnuksen "suma-ev.de" verkkosivustoilla, seuraavat tiedot kerätään ja tallennetaan enintään yhdeksi viikoksi:',
            'function' => 'Kun vierailet verkkotunnuksen "suma-ev.de" verkkosivustoilla, seuraavat tiedot kerätään ja tallennetaan enintään yhdeksi viikoksi:',
            'other' => 'Muilla verkkotunnuksiemme verkkosivustoilla käsittelemme kerättyjä tietoja vain kyselyihin vastaamiseksi ja tämän tietosuojaselosteen muiden kohtien mukaisesti.',
            'startpage' => 'MetaGer-palvelumme aloitussivulla käytämme lähettämääsi käyttäjäagenttia näyttääksemme sinulle selaimellesi sopivat laajennuksen asennusohjeet.',
        ],
        'newsletter' => [
            'title' => 'Rekisteröidy SUMA-EV:n uutiskirjeeseen',
            'description' => 'Jotta pysyisit ajan tasalla toiminnastamme, tarjoamme sähköpostitse uutiskirjeen. Säilytämme seuraavat tiedot, kunnes peruutat uutiskirjeen tilauksen:',
            'contact' => 'Käytämme näitä tietoja yksinomaan uutiskirjeemme lähettämiseen, emmekä missään tapauksessa luovuta niitä kolmansille osapuolille.',
        ],
        'maps' => [
            'title' => 'Maps.MetaGer.de käyttö',
            'description' => 'MetaGer-karttapalvelua käytettäessä luodaan seuraavat tiedot:',
            'ip' => 'Käytämme IP-osoitettasi arvioidaksemme hyvän aloituspaikan, johon kartta aluksi kohdistetaan. Tätä varten IP-osoitteesi käsitellään paikallisesti. Tuloksia ei tallenneta mihinkään, ja ne poistetaan välittömästi pyyntösi jälkeen.',
        ],
        'proxy' => [
            'title' => 'Anonymisoivan välityspalvelimen käyttö',
            'description' => 'Anonymisoivaa välityspalvelinta käytettäessä luodaan seuraavat tiedot:',
            'session' => 'Painikkeen ”:button” kautta katselemasi sivut lataa palvelimillamme toimiva selain; laitteesi saa niistä vain esityksen. Jokainen istunto saa oman, juuri käynnistetyn selaimen, jota kukaan muu ei käytä, joten muut käyttäjät eivät koskaan näe sivujasi tai tietojasi. Selain säilyttää evästeet, kirjautumiset verkkosivustoille, historian ja lataukset vain istuntosi ajan. Istunto kestää 15 minuuttia. Niin kauan kuin käytät selainta, se jatkuu 15 minuuttia kerrallaan; voit lopettaa sen milloin tahansa itse painikkeella ”Sulje istunto”. Kun istunto päättyy, poistamme kaiken.',
            'hibernation' => 'Jos kukaan ei katso käynnissä olevaa istuntoa muutamaan minuuttiin, asetamme sen lepotilaan vapauttaaksemme palvelinkapasiteettia: tallennamme sen selaimen tilan (evästeet, kirjautumiset, verkkosivustojen tallentamat tiedot, avoimet välilehdet historioineen ja lomakesyötteineen, lataukset ja välimuistiin tallennettu sivusisältö) salattuna omaan objektitallennustilaamme ja suljemme selaimen. Jos palaat istunnon vielä ollessa käynnissä, palautamme selaimen näistä tiedoista. Näiden tietojen avain säilytetään niistä erillään. Tallennettu tila ja sen avain poistetaan heti, kun palaat tai istunto päättyy, ja viimeistään yhden päivän kuluttua. Oikeusperuste on tietosuoja-asetuksen 6 artiklan 1 kohdan b alakohta.',
        ],
        'quote' => [
            'title' => 'Sitaattihaun käyttö',
            'description' => 'Syötettyä hakusanaa käytetään hakutulosten etsimiseen viittaustietokannasta. Toisin kuin MetaGer-verkkohauissa, hakusanaa ei tarvitse välittää kolmansille osapuolille, koska viittaustietokanta sijaitsee palvelimellamme. Muita tietoja ei tallenneta eikä luovuteta.',
        ],
        'asso' => [
            'title' => 'Assosiaattorin käyttö',
            'description' => 'Assosiaattori käyttää hakusanaa määrittääkseen ja näyttääkseen siihen liittyvät termit. Muita tietoja ei tallenneta eikä välitetä eteenpäin.',
        ],
        'mapsapp' => [
            'title' => 'MetaGer-sovelluksen käyttö',
            'description' => 'MetaGer-sovelluksen käyttö on sama kuin MetaGerin käyttö verkkoselaimen kautta.',
        ],
        'plugin' => [
            'title' => 'MetaGer-lisäosan käyttö',
            'description' => 'MetaGer-lisäosaa käytettäessä luodaan seuraavat tiedot:',
        ],
        'membership' => [
            'title' => 'SUMA-EV-jäsenyyden hakeminen ja hallinnointi',
            'description' => 'SUMA-EV-jäsenyyttä haettaessa ja jäsenyyden voimassaoloaikana kerätään seuraavat tiedot:',
            'contact' => 'Yksityishenkilöiden osalta nimi ja sähköpostiosoite; organisaatioiden osalta organisaation nimi, sen arvioitu koko sekä yhteyshenkilön nimi ja sähköpostiosoite. Postiosoite on vapaaehtoinen, ja jos se annetaan, sitä käytetään erityisesti lahjoituskuitin lähettämiseen. Emme luovuta näitä tietoja missään tapauksessa kolmansille osapuolille.',
            'payment' => 'Käytämme maksutietojasi yksinomaan jäsenmaksusi säännölliseen perimiseen. Se, miten käsittelemme niitä, kenelle ne toimitetaan ja kuinka kauan säilytämme niitä, on kuvattu kohdassa ”Maksujen käsittely”.',
            'reduction' => 'Jos haet alennettua jäsenmaksua, käsittelemme lataamasi todistusasiakirjan (esim. tilisiirtoilmoituksen) yksinomaan sen tarkistamiseksi, oletko oikeutettu alennukseen. Tällainen todistusasiakirja voi sisältää GDPR:n 9 artiklan mukaisia erityisen arkaluonteisia tietoja; siksi säilytämme sitä vain niin kauan kuin tarkistus vaatii, emmekä luovuta sitä kolmansille osapuolille.',
            'crm' => 'Jäsenyyksien hallinnointiin käytämme omaa jäsenhallintajärjestelmäämme, jota myös SUMA-EV ylläpitää. Edellä luetellut tiedot säilytetään siellä jäsenyytesi keston ajan ja sen jälkeen lakisääteisten säilytysaikojen ajan. Jäsenyytesi on myös liitetty MetaGer-avaimeen, jonka kautta jäsenmaksusi hyvitetään MetaGer-käyttöluottona (katso ”MetaGer-avaimen lunastaminen”).',
            'cookies' => 'Hakulomake ja jäsenportaali eivät tallenna evästeitä, kun avaat ne pelkästään. Vasta kun lähetät lomakkeen tai kirjaudut jäsenportaaliin, tallennamme teknisesti välttämättömän istuntoevästeen, jotta voimme esimerkiksi ilmoittaa sinulle syöttövirheistä tai pitää sinut kirjautuneena sisään. Eväste vanhenee kahden tunnin käyttämättömyyden jälkeen ja poistetaan, kun kirjaudut ulos. Jos avaat lomakkeen linkin kautta, jossa on määritetty eri kieli kuin selaimesi kieliasetuksessa, tallennamme kyseisen kielen evästeeseen, joka poistetaan, kun suljet selaimesi. Oikeusperusteena on TDDDG:n 25 §:n 2 momentin 2 kohta.',
        ],
        'payments' => [
            'title' => 'Maksujen käsittely',
            'description' => 'SUMA-EV:lle suoritettavat maksut – tällä hetkellä jäsenmaksut, tulevaisuudessa myös lahjoitukset ja MetaGer-avaimet – käsitellään omalla maksujärjestelmällämme, jota myös SUMA-EV ylläpitää. Tällöin syntyy seuraavat tiedot:',
            'ip' => 'Ainoastaan maksettaessa SEPA-suoraveloituksella: osana suoraveloitusvaltuutuksesi tietoja (katso alla). Muussa tapauksessa tietoja ei tallenneta.',
            'useragent' => 'Ainoastaan maksettaessa SEPA-suoraveloituksella: osana suoraveloitusvaltuutuksesi tietoja (katso alla). Muussa tapauksessa tietoja ei tallenneta.',
            'contact' => 'Saamme nimesi ja sähköpostiosoitteesi palvelusta, josta olet maksamassa (esim. jäsenhakemuksesta). Käytämme niitä maksuasi koskeviin sähköposteihin, kuten pankkisiirron tietoihin, maksulinkkeihin tai maksumuistutuksiin.',
            'payment' => 'Maksutavasta, tilinhaltijasta ja IBAN-numerosta riippuen tiedot, jotka viittaavat PayPal-tiliisi tai korttiisi kyseisen palveluntarjoajan järjestelmässä, sekä kunkin maksun summa, ajankohta ja tila.',
            'methods' => 'Käsittelemme SEPA-suoraveloitukset ja pankkisiirrot itse; suoraveloitukset toimitetaan pankillemme, ja niissä ilmoitetaan tilinhaltijan tiedot, IBAN-numero, summa ja valtuutuksen viitenumero. Kun maksat PayPalilla, syötät tietosi suoraan PayPal (Europe) S.à r.l. et Cie, S.C.A.:lle; vasta kun valitset PayPalin maksutavaksi, maksusivu lataa PayPalin ohjelmakoodin, joka välittää PayPalille IP-osoitteesi ja antaa sille luvan asettaa omia evästeitään. Kun maksat kortilla tai Wero-palvelulla, syötät tietosi suoraan VR Payment GmbH:lle. Emme koskaan saa korttinumeroita tai PayPal- tai Wero-kirjautumistietoja, vaan ainoastaan viitteen, jonka avulla voimme periä toistuvia maksuja. Oikeusperusteena on GDPR:n 6 artiklan 1 kohdan b alakohta.',
            'mandate' => 'Jos annat meille SEPA-suoraveloitusvaltuutuksen verkossa, tallennamme valtuutuksen sisällön (tilinhaltija, IBAN, valtuutuksen viitenumero, summa ja veloitusväli sekä sinulle näytetty valtuutuksen teksti) sekä valtuutuksen antamisajankohdan, IP-osoitteesi ja käyttäjäagentin. Tarvitsemme tätä tietoa todistaaksemme pankillemme, että olet antanut valtuutuksen, jos suoraveloituksesta syntyy riita; näytämme tiedot pankille vain tällaisessa tapauksessa. Oikeusperusteena on GDPR:n 6 artiklan 1 kohdan b alakohta sekä oikeutettu etumme pystyä todistamaan valtuutuksen (GDPR:n 6 artiklan 1 kohdan f alakohta).',
            'cookies' => 'Maksusivut eivät itsessään aseta evästeitä, kun avaat ne. Vain jos syöttämäsi tiedot ovat puutteellisia tai virheellisiä, asetamme hetkellisesti teknisesti välttämättömän istuntoevästeen virheiden näyttämiseksi; se poistetaan heti, kun virheet on näytetty (TDDDG:n 25 §:n 2 momentin 2 kohta).',
            'retention' => 'Jos maksua ei suoriteta, koska keskeytät sen, poistamme nimesi ja sähköpostiosoitteesi viikon kuluttua siitä, kun maksuprosessi on päättynyt. Jos esimerkiksi jäsenhakemus hylätään ennen kuin maksuja on peritty, poistamme maksutietosi ja valtuutustiedot välittömästi. Kaikki muut maksutiedot ja valtuutustiedot säilytetään niin kauan kuin maksusuhde on voimassa ja sen jälkeen lakisääteisten säilytysaikojen ajan (enintään 10 vuotta).',
        ],
    ],
    'description' => [
        'preferences' => [
            'title' => 'Käyttäjän asetukset',
            'description' => 'Lomaketietojen ja käyttäjäagenttien lisäksi selain siirtää usein myös muita tietoja. Näitä ovat esimerkiksi kielivalinta, hakuasetukset, hyväksy-otsikot, älä jäljitä -otsikot ja paljon muuta.',
        ],
        'title' => 'Tuloksena saatujen tietojen kuvaus',
        'ip' => [
            'title' => 'Internet-protokollaosoite',
            'description' => 'Internet-protokollaosoite (jäljempänä IP-osoite) on pakollinen MetaGerin kaltaisten verkkopalvelujen käyttämiseksi. IP-osoite yhdessä päivämäärän kanssa - puhelinnumeron tapaan - yksilöi selvästi Internet-yhteyden ja sen omistajan. Yleensä IP-osoitteen kolme ensimmäistä (yhteensä neljästä) lohkoa eivät ole henkilökohtaisia. Jos IP:n takimmaiset lohkot lyhennetään, lyhennetty osoite yksilöi likimääräisen maantieteellisen alueen Internet-yhteyden ympärillä.',
            'example_full' => 'Esimerkkejä (täydellinen IP-osoite)',
            'example_partial' => 'Esimerkkejä (vain kaksi ensimmäistä lohkoa)',
        ],
        'useragent' => [
            'title' => 'Käyttäjän agentin tunniste',
            'description' => 'Kun kutsut verkkosivuston, selaimesi lähettää automaattisesti tunnisteen, joka sisältää yleensä tietoja käytetystä selaimesta ja käyttöjärjestelmästä. Verkkosivustot voivat käyttää tätä selaimen tunnistetta (ns. käyttäjäagentti) esimerkiksi mobiililaitteiden tunnistamiseen ja räätälöityjen tulosteiden esittämiseen.',
            'example' => 'Esimerkki',
        ],
        'payment' => [
            'title' => 'Maksutiedot',
            'description' => 'MetaGer-avainta ostettaessa tarvitaan erilaisia maksutietoja maksupalvelun tarjoajasta riippuen.',
            'examples' => 'Esimerkkejä',
            'name' => 'Max Mustermann, mail@example.com',
            'card' => 'Luottokortin numeron viimeiset numerot',
        ],
        'query' => [
            'title' => 'Syötetty hakukysely',
            'description' => 'Syötetyt hakusanat ovat ehdottoman välttämättömiä verkkohakua varten. Niistä ei yleensä saada henkilötietoja, muun muassa siksi, että niillä ei ole kiinteää rakennetta.',
            'examples' => 'Esimerkkejä',
            'example_1' => 'vedenkulutus suihku',
            'example_2' => 'Sanoitukset Puussa käki',
        ],
        'contact' => [
            'title' => 'Yhteystiedot',
            'description' => 'Hierunter fällt der von Ihnen angegebene Name (Vor- und Nachname), sowie Ihre E-Mail Adresse. Diese Daten nutzen wir ausschließlich, um Ihnen zu antworten und geben Sie unter keinen Umständen weiter an Dritte.',
        ],
        'message' => [
            'title' => 'Viesti',
            'description' => 'Tähän syötetty viesti välitetään meille ja sitä käytetään pyyntösi käsittelyyn.',
        ],
        'error' => [
            'title' => 'Virheilmoitus (pinojälki)',
            'description' => 'Kun sovelluksessamme ilmenee tekninen virhe, virheen kuvaus ja pinojälki luodaan automaattisesti. Näin näemme, missä kohdassa lähdekoodia virhe tapahtui, jotta voimme korjata sen.',
        ],
        'reduction' => [
            'title' => 'Todistus alennetusta jäsenmaksusta',
            'description' => 'Asiakirja, jonka lataat todistaaksesi oikeutesi alennettuun jäsenmaksuun, esimerkiksi ilmoitus, jossa vahvistetaan siirtomaksujen vastaanottaminen.',
        ],
    ],
    'data' => [
        'payment' => 'Maksutiedot',
        'ip' => 'IP-osoite',
        'useragent' => 'User-Agent',
        'query' => 'Hakukysely',
        'preferences' => 'Käyttäjän asetukset',
        'contact' => 'Yhteystiedot',
        'message' => 'Viesti',
        'referrer' => 'lähettämäsi lähettäjä',
        'gps' => 'Sijaintitiedot',
        'optional' => 'valinnainen',
        'unused' => 'Ei tallenneta eikä jaeta.',
        'error' => 'Virheilmoitus',
        'reduction' => 'Pienentämisen todistus',
    ],
    'responsible_party' => [
        'title' => 'Vastuuhenkilöt ja yhteyshenkilöt',
        'description' => 'MetaGeriä ja siihen liittyviä palveluja ylläpitää <a href="https://suma-ev.de">SUMA-EV</a>, joka on myös tämän lausuman laatija. Tässä lausunnossa "me" tarkoittaa yleensä SUMA-EV:tä. Löydät yhteystietomme osoitteesta <a href=":link_impress">Jälki</a>. Meidät tavoittaa sähköpostitse <a href=":link_contact">yhteystietosivumme</a> kautta.',
    ],
    'hosting' => [
        'title' => 'Hosting',
        'description' => 'Me, SUMA-EV, hallinnoimme palveluitamme, ja niitä käytetään Hetzner Online GmbH:lta vuokratulla laitteistolla.',
    ],
    'base' => [
        'title' => 'Käsittelyn oikeusperusta',
        'description' => 'Henkilökohtaisten tietojesi käsittelyn oikeusperusteena on joko Art. 6 (1) (a) GDPR, jos annat suostumuksesi käsittelyyn käyttämällä palveluitamme, tai Art. 6 artiklan 1 kohdan f alakohta, jos käsittely on tarpeen oikeutettujen etujemme suojaamiseksi, tai muu oikeusperusta, jos ilmoitamme siitä erikseen.',
    ],
    'rights' => [
        'title' => 'Oikeutesi käyttäjänä (ja velvollisuutemme)',
        'description' => 'Jotta voit myös suojella henkilötietojasi, selvitämme (DSGVO:n 13 artiklan mukaisesti), että sinulla on seuraavat oikeudet:',
        'information' => [
            'title' => 'Oikeus antaa tietoja',
            'description' => 'Sinulla on oikeus (yleisen tietosuoja-asetuksen 15 artikla) pyytää meiltä milloin tahansa tietoja siitä, onko meillä (metager.de ja SUMA-EV) sinua koskevia tietoja ja jos on, niin mitä tietoja. Lähetämme sinulle mahdollisimman pian, eli muutaman päivän kuluessa, täydellisen kopion tiedoista, jotka olemme tallentaneet tai muuten tallentaneet sinusta GDPR:n 15 artiklan 3 kohdan 1 alakohdan mukaisesti. Suosimme tässä sähköistä menetelmää yleisen tietosuoja-asetuksen 15 artiklan 3 kohdan 3 alakohdan mukaisesti; tätä tarkoitusta varten tallennamme sähköpostiosoitteesi käsittelyn ajaksi. Ilmoitathan meille, jos haluat tiedot nimenomaan paperiversiona.',
        ],
        'correction' => [
            'title' => 'Oikeus oikaisuun ja täydennykseen',
            'description' => 'Yleisen tietosuoja-asetuksen 16 artiklan mukaan. Jos olemme tallentaneet sinusta virheellisiä tietoja, voit pyytää niiden korjaamista. Tämä koskee myös puuttuvia osia, jolloin sinulla on oikeus täydentää niitä.',
        ],
        'deletion' => [
            'title' => 'Oikeus tietojen poistamiseen',
            'description' => 'Yleisen tietosuoja-asetuksen 17 artiklan mukaan',
        ],
        'processing' => [
            'title' => 'Oikeus käsittelyn rajoittamiseen',
            'description' => 'Yleisen tietosuoja-asetuksen 18 artiklan mukaisesti; Jos olet esimerkiksi pyytänyt meitä poistamaan tai muuttamaan sinua koskevia tietoja, voit määrätä meille käsittelykiellon siksi ajaksi, joka meiltä kuluu siihen. Tämä on mahdollista riippumatta siitä, muutammeko, poistammeko jne. kyseiset tiedot lopulta.',
        ],
        'complaint' => [
            'title' => 'Oikeus tehdä valitus',
            'description' => 'Yleisen tietosuoja-asetuksen 13 artiklan 2 kohdan d alakohdan mukaan voit tehdä meistä valituksen Ala-Saksin osavaltion tietosuojavaltuutetulle. Verkossa: <a href="https://www.lfd.niedersachsen.de/startseite/">Tietosuojavastaava</a>',
        ],
        'opposition' => [
            'title' => 'Oikeus vastustaa käsittelyä',
            'description' => 'Yleisen tietosuoja-asetuksen 21 artiklan mukaan esimerkiksi jos olet luettelossa ja haluat olla siinä, voit silti kieltää tietojen käsittelyn tai jatkokäsittelyn.',
        ],
        'portability' => [
            'title' => 'Oikeus tietojen siirrettävyyteen',
            'description' => 'Yleisen tietosuoja-asetuksen 20 artiklan mukaan; Tämä tarkoittaa, että meidän on toimitettava sinulle pyydetyt tiedot luettavassa, mahdollisesti koneellisesti luettavassa tai tavanomaisessa muodossa, jotta voisit antaa tiedot sellaisenaan toisen henkilön käyttöön (siirtää).',
        ],
        'obligation_notify' => [
            'title' => 'Ilmoitusvelvollisuus henkilötietojen korjaamisen tai poistamisen tai käsittelyn rajoittamisen yhteydessä:',
            'description' => 'Yleisen tietosuoja-asetuksen 19 artiklan mukaan; jos olisimme antaneet meille antamasi tiedot kolmansien osapuolten käyttöön (mitä emme koskaan tee), meidän olisi ilmoitettava heille, että poistamme, muutamme jne. pyyntösi mukaisesti.',
        ],
        'perception' => 'Näiden oikeuksien käyttämiseksi riittää, että otat meihin yhteyttä <a href=":contact_link">yhteystietosivumme</a> kautta. Jos haluat mieluummin kirjelomakkeen, lähetä meille postia toimistomme osoitteeseen:',
    ],
    'changes' => [
        'title' => 'Muutokset tähän lausumaan',
        'description' => 'Kuten tarjouksemme, myös tämä tietosuojaseloste muuttuu jatkuvasti. Siksi sinun on syytä lukea ne säännöllisesti uudelleen.',
        'date' => 'Tämä versio tietosuojakäytännöstämme on päivätty: :date',
    ],
    'monitoring' => [
        'title' => 'Virheiden seuranta ja sovellusten valvonta',
        'description' => 'Palveluidemme luotettavuuden varmistamiseksi käytämme avoimen lähdekoodin virheenseurantatyökalua GlitchTipiä sekä sovellustemme taustapuolella että käyttöliittymässä. GlitchTip toimii yksinomaan omalla infrastruktuurillamme; tietoja ei jaeta eikä lähetetä millekään kolmannen osapuolen analytiikka- tai valvontapalveluntarjoajalle.',
        'collected' => [
            'title' => 'Mitä tietoja syntyy',
            'description' => 'Kun verkkosovelluksessamme tai palvelimillamme ilmenee virhe, keräämme automaattisesti seuraavat tiedot:',
            'error' => 'Virheen kuvaus ja pinojälki, josta käy ilmi, missä kohdassa koodia virhe on tapahtunut.',
            'useragent' => 'Selaimen tyyppi, käyttöjärjestelmä ja laitteen arvioitu tyyppi, jotka on määritetty käyttäjäagentin perusteella.',
            'url' => 'Sen sivun tai toiminnon osoite (URL), jossa virhe ilmeni.',
        ],
        'not_collected' => [
            'title' => 'Mitä tietoja ei tuoteta',
            'description' => 'IP-osoitteesi poistetaan ennen kuin se lähetetään GlitchTipille, eikä se pääse järjestelmään lainkaan. Emme yhdistä virheraportteja mihinkään henkilöön tai käyttäjätiliin – emme edes kirjautuneiden käyttäjien osalta. Emme myöskään kerää salasanoja, maksutietoja tai lomakkeiden tai viestien sisältöä, joita lähetät palveluidemme kautta.',
        ],
        'extension' => 'MetaGer-selainlaajennus raportoi virheet samalla tavalla. Firefoxissa voit poistaa tämän käytöstä lisäosan käyttöoikeuksista; laajennus ei koskaan lähetä hakusanoja tai avaintasi.',
        'app' => 'Kaatumisen jälkeen MetaGer Maps -sovellus lähettää virheraportin vain, jos annat siihen suostumuksesi (yleisen tietosuoja-asetuksen 6 artiklan 1 kohdan a alakohta), halutessasi myös kaikista tulevista. Voit peruuttaa sen milloin tahansa sovelluksen valikossa. Raportti sisältää virheen kuvauksen ja pinojäljen, ajankohdan, sovelluksen version, Android-version ja laitteen mallin, mutta ei koskaan sijaintiasi, hakujasi tai reittejäsi.',
        'retention' => 'Säilytämme virheraportteja 30 päivän ajan, minkä jälkeen ne poistetaan automaattisesti.',
        'base' => 'Tämän käsittelyn oikeusperusteena on oikeutettu etumme tarjota palveluitamme luotettavasti ja turvallisesti (GDPR:n 6 artiklan 1 kohdan f alakohta).',
    ],
];

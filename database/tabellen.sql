-- Database van Ontmoet de Oudegracht: de tabellen, de punten van het archief en de vaste teksten.
-- Opnieuw aanmaken: importeer dit bestand in phpMyAdmin of met de mysql-client.
-- Een gebruiker voor het CMS maak je daarna met database/maak-gebruiker.php.

SET NAMES utf8mb4;
DROP DATABASE IF EXISTS oudegracht;
CREATE DATABASE oudegracht CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE oudegracht;

CREATE TABLE gebruikers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    naam VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    wachtwoord VARCHAR(255) NOT NULL -- alleen de hash van password_hash()
);

-- Foute inlogpogingen. Na vijf pogingen moet iemand even wachten.
CREATE TABLE inlogpogingen (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(320) NOT NULL,
    tijd TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE punten (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nummer VARCHAR(5) NOT NULL,          -- zoals 1 of 1a
    titel VARCHAR(100) NOT NULL,
    titel_en VARCHAR(100) NOT NULL DEFAULT '', -- Engels, leeg betekent: toon de Nederlandse tekst
    tekst TEXT NOT NULL,
    tekst_en TEXT NOT NULL DEFAULT (''),
    tijd DECIMAL(5, 1) NOT NULL,         -- seconde in de film waarop de boot er is
    lat DECIMAL(8, 6) NOT NULL,
    lng DECIMAL(8, 6) NOT NULL,
    zichtbaar BOOLEAN NOT NULL DEFAULT TRUE,
    gewijzigd_door INT UNSIGNED NULL,
    gewijzigd_op TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (gewijzigd_door) REFERENCES gebruikers (id) ON DELETE SET NULL
);

CREATE TABLE afbeeldingen (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    punt_id INT UNSIGNED NOT NULL,
    bestand VARCHAR(255) NOT NULL,       -- pad vanaf de map src
    alt VARCHAR(255) NOT NULL,
    alt_en VARCHAR(255) NOT NULL DEFAULT '',
    bijschrift VARCHAR(500) NOT NULL,
    bijschrift_en VARCHAR(500) NOT NULL DEFAULT '',
    bron VARCHAR(255) NOT NULL,
    volgorde TINYINT UNSIGNED NOT NULL DEFAULT 1,
    FOREIGN KEY (punt_id) REFERENCES punten (id) ON DELETE CASCADE
);

CREATE TABLE teksten (
    sleutel VARCHAR(50) PRIMARY KEY,     -- zoals start_titel, dezelfde naam als data-tekst in index.html
    tekst TEXT NOT NULL,
    tekst_en TEXT NOT NULL DEFAULT (''),
    gewijzigd_door INT UNSIGNED NULL,
    gewijzigd_op TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (gewijzigd_door) REFERENCES gebruikers (id) ON DELETE SET NULL
);

-- De punten en afbeeldingen uit het bronmateriaal van Het Utrechts Archief

INSERT INTO punten (id, nummer, titel, tekst, tijd, lat, lng) VALUES
    (1, '1', 'De Gaardbrug', 'De Gaardbrug is een van de bruggen over de Utrechtse Oudegracht en ontleent haar naam aan de vroegere bisschoppelijke tuin, die ook wel de ‘gaard’ werd genoemd. Vanaf de brug is er zicht op de Oudegracht en de Domtoren, dit maakt het een populaire plek om foto’s te maken.', 3, 52.0892, 5.12117),
    (2, '1a', 'De middeleeuwse werven en werfkelders', 'Langs de gracht zie je de bijzondere combinatie van een hoger gelegen straat en een lager gelegen werf aan het water. Handelaren gebruikten de werfkelders om goederen op te slaan en rechtstreeks vanaf schepen aan te voeren. Zo groeide de Oudegracht uit tot een belangrijke handelsroute door de stad.', 20, 52.0888, 5.12133),
    (3, '1b', 'Café De Postillon', '', 38, 52.08928, 5.12112),
    (4, '1c', 'Lijnmarkt en Lichte Gaard', '', 61, 52.0897, 5.12087),
    (5, '2', 'Maartensbrug', 'De Maartensbrug is de oudste brug over de Utrechtse Oudegracht. De brug werd oorspronkelijk de Borchbrug genoemd, omdat hij toegang gaf tot de bisschoppelijke burcht op de plek van het huidige Domplein. De eerste stenen brug werd in 1404 gebouwd en in 1906 verbreed om ruimte te maken voor het toenemende verkeer en de paardentram. De huidige naam verwijst naar Sint-Maarten, de beschermheilige van Utrecht.', 77, 52.0904, 5.12039),
    (6, '2a', 'Vismarkt', 'De Vismarkt is de oudste markt van Utrecht. Al eeuwenlang wordt op het gedeelte van de Oudegracht tussen de Stadhuisbrug en de Maartensbrug vis verhandeld. Dit deel van de gracht ontleent zijn naam dan ook aan de markt.', 103, 52.09064, 5.1203),
    (7, '3', 'Kalisbrug', 'De Kalisbrug, ook wel Visbrug genoemd, vormde een belangrijk onderdeel van de Vismarkt en diende als visafslag. Wanneer er voldoende vis was aangevoerd, kondigde de stadsomroeper de verkoop aan. De vis werd vers gehouden in viskaren die in de gracht hingen en verkocht vanaf visbanken op de brug. De traditionele vismarkt verdween aan het begin van de 20e eeuw, maar in de winkels aan de Vismarkt bleven nog lange tijd visverkopers actief. De laatste traditionele viswinkel sloot in 1970.', 114, 52.09088, 5.12023),
    (8, '4', 'De Stadhuisbrug en het stadhuis', 'De Stadhuisbrug dankt haar naam aan het Utrechtse stadhuis dat direct aan de brug ligt. Op deze plek zetelde het stadsbestuur al vanaf de 14e eeuw. De brug ontstond in de 16e eeuw, toen twee bestaande bruggen, de Broodbrug en de Huidenbrug, met elkaar werden verbonden en overkluisd. Het plein dat hierdoor ontstond, werd gebruikt voor openbare afkondigingen van besluiten van het stadsbestuur en kreeg later de naam Stadhuisbrug.', 138, 52.09148, 5.11974);

INSERT INTO afbeeldingen (punt_id, bestand, alt, bijschrift, bron, volgorde) VALUES
    (1, 'media/punten/22122.jpg', 'Donkere boog van een brug, met daarachter verlichte huizen en nog een brug', 'Doorkijk onder de boog van de Gaardbrug, met op de achtergrond de Maartensbrug en rechts de Donkere Gaard.', 'Het Utrechts Archief, nr. 22122 (C. Stevens)', 1),
    (1, 'media/punten/903109.jpg', 'Fietsen en bloembakken aan de leuning van de brug, met uitzicht over de gracht', 'Gezicht op de Oudegracht vanaf de Gaardbrug, met links de achtergevels van de panden aan de Lijnmarkt en rechts de Donkere Gaard.', 'Het Utrechts Archief, nr. 903109', 2),
    (2, 'media/punten/67316.jpg', 'Werf aan het water met deuren van kelders in de kademuur en een trap naar de straat', 'Gezicht op de werfkelder ter hoogte van het pand Oudegracht 190, met links een gedeelte van de Gaardbrug.', 'Het Utrechts Archief, nr. 67316 (Gemeentearchief Utrecht)', 1),
    (3, 'media/punten/906087.jpg', 'Hoekhuis van vier verdiepingen met een café op de begane grond', 'Gezicht op de voorgevel van het pand Lijnmarkt 50 (Café de Postillon) bij de Gaardbrug.', 'Het Utrechts Archief, nr. 906087 (D.C. Goosen)', 1),
    (4, 'media/punten/1587.jpg', 'Oude ingekleurde kaart van de gracht met huizen recht aan het water', 'Gezicht op de Oudegracht met op de achtergrond de Maartensbrug; links de achtergevels van enkele huizen aan de Lijnmarkt; rechts de achtergevels van de huizen Donkere Gaard 1-13.', 'Het Utrechts Archief, nr. 1587', 1),
    (4, 'media/punten/835793.jpg', 'Brede gracht met een brug met twee bogen en huizen aan beide kanten', 'Gezicht over de Oudegracht met rechts de Lichte Gaard, in het midden de Maartensbrug en links de achtergevels van enkele huizen aan de Lijnmarkt.', 'Het Utrechts Archief, nr. 835793 (Fotodienst GAU)', 2),
    (4, 'media/punten/852287.jpg', 'Smalle foto van de gracht met hoge huizen die in het water weerspiegelen', 'Gezicht op de Oudegracht vanaf de Gaardbrug, met links de achterzijdes van de huizen aan de Lijnmarkt, rechts de Donkere Gaard en op de achtergrond de Maartensbrug.', 'Het Utrechts Archief, nr. 852287 (Euro Color Cards)', 3),
    (5, 'media/punten/822378.jpg', 'Brug met twee bogen die in het gladde water weerspiegelen', 'Gezicht op de Maartensbrug vanaf de Gaardbrug; op de achtergrond het Stadhuis.', 'Het Utrechts Archief, nr. 822378 (Fotodienst GAU)', 1),
    (5, 'media/punten/406922.jpg', 'Man op een schuit vol kratten, net voor de boog van een brug', 'Een schuit met kratten in de Oudegracht, ter hoogte van de Maartensbrug.', 'Het Utrechts Archief, nr. 406922 (S. Budde)', 2),
    (5, 'media/punten/822375.jpg', 'De twee bogen van de brug van dichtbij, met fietsen aan de leuning', 'Gezicht op de Maartensbrug vanaf de werf onder de Lichte Gaard; op de achtergrond de achtergevels van enkele panden aan de Choorstraat.', 'Het Utrechts Archief, nr. 822375 (Fotodienst GAU)', 3),
    (6, 'media/punten/816418.jpg', 'Kademuur met houten steigers en een opengebroken kelder aan het water', 'De restauratie van de kelder aan de Zoutmarkt achter het pand Choorstraat 42. Links een gedeelte van de Maartensbrug.', 'Het Utrechts Archief, nr. 816418 (F.F. van der Werf)', 1),
    (7, 'media/punten/603347.jpg', 'Tekening van een brug met een huisje met puntdak, veel mensen en marktkramen', 'Gezicht op de Oudegracht en de Vismarkt uit het zuiden, met de Kalisbrug met het visafslaghuisje en op de achtergrond de zijgevel van het stadhuis.', 'Het Utrechts Archief, nr. 603347 (W.C. van Dijk)', 1),
    (7, 'media/punten/852298.jpg', 'Terras op de werf met rode stoelen, met erachter een brug', 'Gezicht op de Kalisbrug, met op de voorgrond een terras op de werf langs de Oudegracht, geheel links de huizen aan de Zoutmarkt en rechts de Vismarkt. Op de achtergrond het Stadhuis.', 'Het Utrechts Archief, nr. 852298 (Euro Color Cards)', 2),
    (7, 'media/punten/852310.jpg', 'Mensen in gekleurde stoelen op een zonnig terras op de brug', 'Het terras op de Kalisbrug, met op de achtergrond de panden aan de Vismarkt.', 'Het Utrechts Archief, nr. 852310 (Euro Color Cards)', 3),
    (8, 'media/punten/83650.jpg', 'Boog van de brug boven het water, in zwart-wit', 'Gezicht op de westzijde van de Stadhuisbrug over de Oudegracht, uit het zuidwesten.', 'Het Utrechts Archief, nr. 83650 (Fotodienst GAU)', 1),
    (8, 'media/punten/119657.jpg', 'Werf langs het water met bomen in herfstkleuren', 'Gezicht op de werf langs de Oudegracht, tussen de Bezembrug (achtergrond) en de Stadhuisbrug.', 'Het Utrechts Archief, nr. 119657 (W.M.P.A. en M.L. Bakx)', 2),
    (8, 'media/punten/856849.jpg', 'Terras met parasols op de werf onder een grote boom', 'Gezicht op het terras aan de Oudegracht ter hoogte van de Stadhuisbrug.', 'Het Utrechts Archief, nr. 856849 (J.M. Vermeulen)', 3);

-- De teksten van het startscherm en het colofon, aan te passen in het CMS

INSERT INTO teksten (sleutel, tekst) VALUES
    ('start_titel', 'Vaar mee over de Oudegracht van 1929'),
    ('start_tekst', 'Tussen de Gaardbrug en de Bezembrug ligt een bijzonder stuk van de Utrechtse Oudegracht. Je vindt er historische bruggen, oude handelshuizen, werfkelders en sporen van het middeleeuwse handelsleven. Een aantal plekken worden tijdens het boottochtje uitgelicht.'),
    ('colofon_archief', 'Het Utrechts Archief is het geheugen van de stad en de provincie Utrecht. Het bewaart documenten, foto''s, kaarten en films over de geschiedenis van Utrecht, voor iedereen. Bezoekadres: Hamburgerstraat 28, Utrecht.'),
    ('colofon_applicatie', 'Deze applicatie hoort bij de tentoonstelling Ontmoet de Oudegracht. In 2027 bestaat de Oudegracht 900 jaar. De film uit 1929 is gemaakt door Polygoon. De film, de teksten en de afbeeldingen komen van Het Utrechts Archief. De film is stil, het geluid van het water is later toegevoegd. De vormen op de kaart zijn van OpenStreetMap (openstreetmap.org/copyright).'),
    ('colofon_maker', 'Lars (LarsM.dev), student Webdevelopment aan het Grafisch Lyceum Utrecht.');

-- De Engelse vertaling van de punten, de afbeeldingen en de teksten

UPDATE punten SET titel_en = 'The Gaardbrug', tekst_en = 'The Gaardbrug is one of the bridges over the Oudegracht in Utrecht. It takes its name from the former garden of the bishop, which was also called the ‘gaard’. From the bridge you can see the Oudegracht and the Dom Tower, which makes it a popular place to take photos.' WHERE id = 1;
UPDATE punten SET titel_en = 'The medieval wharves and wharf cellars', tekst_en = 'Along the canal you can see the special combination of a street at a higher level and a wharf down by the water. Merchants used the wharf cellars to store goods and to bring them in directly from ships. This is how the Oudegracht grew into an important trade route through the city.' WHERE id = 2;
UPDATE punten SET titel_en = 'Café De Postillon', tekst_en = '' WHERE id = 3;
UPDATE punten SET titel_en = 'Lijnmarkt and Lichte Gaard', tekst_en = '' WHERE id = 4;
UPDATE punten SET titel_en = 'Maartensbrug', tekst_en = 'The Maartensbrug is the oldest bridge over the Oudegracht in Utrecht. It was originally called the Borchbrug, because it gave access to the bishop’s castle on the site of today’s Domplein. The first stone bridge was built in 1404 and widened in 1906 to make room for the growing traffic and the horse-drawn tram. The present name refers to Saint Martin, the patron saint of Utrecht.' WHERE id = 5;
UPDATE punten SET titel_en = 'Vismarkt (fish market)', tekst_en = 'The Vismarkt is the oldest market in Utrecht. For centuries, fish has been sold on the part of the Oudegracht between the Stadhuisbrug and the Maartensbrug. This part of the canal is therefore named after the market.' WHERE id = 6;
UPDATE punten SET titel_en = 'Kalisbrug', tekst_en = 'The Kalisbrug, also called the Visbrug (fish bridge), was an important part of the Vismarkt and served as the fish auction. When enough fish had been brought in, the town crier announced the sale. The fish was kept fresh in baskets hanging in the canal and sold from fish stalls on the bridge. The traditional fish market disappeared at the start of the 20th century, but fishmongers remained active in the shops on the Vismarkt for a long time. The last traditional fish shop closed in 1970.' WHERE id = 7;
UPDATE punten SET titel_en = 'The Stadhuisbrug and the city hall', tekst_en = 'The Stadhuisbrug (city hall bridge) takes its name from the city hall of Utrecht, which stands right next to the bridge. The city council has met on this spot since the 14th century. The bridge was created in the 16th century, when two existing bridges, the Broodbrug and the Huidenbrug, were joined and covered over. The square this created was used for public announcements of decisions by the city council and was later named Stadhuisbrug.' WHERE id = 8;

UPDATE afbeeldingen SET alt_en = 'Dark arch of a bridge, with sunlit houses and another bridge behind it', bijschrift_en = 'View under the arch of the Gaardbrug, with the Maartensbrug in the background and the Donkere Gaard on the right.' WHERE bestand = 'media/punten/22122.jpg';
UPDATE afbeeldingen SET alt_en = 'Bicycles and flower boxes on the railing of the bridge, with a view over the canal', bijschrift_en = 'View of the Oudegracht from the Gaardbrug, with the rear facades of the buildings on the Lijnmarkt on the left and the Donkere Gaard on the right.' WHERE bestand = 'media/punten/903109.jpg';
UPDATE afbeeldingen SET alt_en = 'Wharf by the water with cellar doors in the quay wall and stairs up to the street', bijschrift_en = 'View of the wharf cellar at Oudegracht 190, with part of the Gaardbrug on the left.' WHERE bestand = 'media/punten/67316.jpg';
UPDATE afbeeldingen SET alt_en = 'Corner building of four storeys with a café on the ground floor', bijschrift_en = 'View of the facade of Lijnmarkt 50 (Café de Postillon) near the Gaardbrug.' WHERE bestand = 'media/punten/906087.jpg';
UPDATE afbeeldingen SET alt_en = 'Old hand-coloured map of the canal with houses right by the water', bijschrift_en = 'View of the Oudegracht with the Maartensbrug in the background; on the left the rear facades of some houses on the Lijnmarkt; on the right the rear facades of the houses at Donkere Gaard 1-13.' WHERE bestand = 'media/punten/1587.jpg';
UPDATE afbeeldingen SET alt_en = 'Wide canal with a two-arched bridge and houses on both sides', bijschrift_en = 'View over the Oudegracht with the Lichte Gaard on the right, the Maartensbrug in the middle and the rear facades of some houses on the Lijnmarkt on the left.' WHERE bestand = 'media/punten/835793.jpg';
UPDATE afbeeldingen SET alt_en = 'Narrow photo of the canal with tall houses reflected in the water', bijschrift_en = 'View of the Oudegracht from the Gaardbrug, with the backs of the houses on the Lijnmarkt on the left, the Donkere Gaard on the right and the Maartensbrug in the background.' WHERE bestand = 'media/punten/852287.jpg';
UPDATE afbeeldingen SET alt_en = 'Bridge with two arches reflected in the smooth water', bijschrift_en = 'View of the Maartensbrug from the Gaardbrug; in the background the city hall.' WHERE bestand = 'media/punten/822378.jpg';
UPDATE afbeeldingen SET alt_en = 'Man on a barge full of crates, just before the arch of a bridge', bijschrift_en = 'A barge with crates on the Oudegracht, near the Maartensbrug.' WHERE bestand = 'media/punten/406922.jpg';
UPDATE afbeeldingen SET alt_en = 'Close-up of the two arches of the bridge, with bicycles on the railing', bijschrift_en = 'View of the Maartensbrug from the wharf below the Lichte Gaard; in the background the rear facades of some buildings on the Choorstraat.' WHERE bestand = 'media/punten/822375.jpg';
UPDATE afbeeldingen SET alt_en = 'Quay wall with wooden scaffolding and an opened-up cellar by the water', bijschrift_en = 'The restoration of the cellar on the Zoutmarkt behind Choorstraat 42. On the left part of the Maartensbrug.' WHERE bestand = 'media/punten/816418.jpg';
UPDATE afbeeldingen SET alt_en = 'Drawing of a bridge with a small house with a pointed roof, many people and market stalls', bijschrift_en = 'View of the Oudegracht and the Vismarkt from the south, with the Kalisbrug and its small fish auction house, and the side of the city hall in the background.' WHERE bestand = 'media/punten/603347.jpg';
UPDATE afbeeldingen SET alt_en = 'Terrace on the wharf with red chairs, with a bridge behind it', bijschrift_en = 'View of the Kalisbrug, with a terrace on the wharf along the Oudegracht in the foreground, the houses on the Zoutmarkt on the far left and the Vismarkt on the right. In the background the city hall.' WHERE bestand = 'media/punten/852298.jpg';
UPDATE afbeeldingen SET alt_en = 'People in coloured chairs on a sunny terrace on the bridge', bijschrift_en = 'The terrace on the Kalisbrug, with the buildings on the Vismarkt in the background.' WHERE bestand = 'media/punten/852310.jpg';
UPDATE afbeeldingen SET alt_en = 'Arch of the bridge above the water, in black and white', bijschrift_en = 'View of the west side of the Stadhuisbrug over the Oudegracht, from the southwest.' WHERE bestand = 'media/punten/83650.jpg';
UPDATE afbeeldingen SET alt_en = 'Wharf along the water with trees in autumn colours', bijschrift_en = 'View of the wharf along the Oudegracht, between the Bezembrug (background) and the Stadhuisbrug.' WHERE bestand = 'media/punten/119657.jpg';
UPDATE afbeeldingen SET alt_en = 'Terrace with parasols on the wharf under a large tree', bijschrift_en = 'View of the terrace on the Oudegracht near the Stadhuisbrug.' WHERE bestand = 'media/punten/856849.jpg';

UPDATE teksten SET tekst_en = 'Sail along the Oudegracht of 1929' WHERE sleutel = 'start_titel';
UPDATE teksten SET tekst_en = 'Between the Gaardbrug and the Bezembrug lies a special part of the Oudegracht in Utrecht. Here you will find historic bridges, old merchants’ houses, wharf cellars and traces of medieval trade. The boat trip highlights a number of places along the way.' WHERE sleutel = 'start_tekst';
UPDATE teksten SET tekst_en = 'Het Utrechts Archief is the memory of the city and province of Utrecht. It keeps documents, photos, maps and films about the history of Utrecht, for everyone. Visiting address: Hamburgerstraat 28, Utrecht.' WHERE sleutel = 'colofon_archief';
UPDATE teksten SET tekst_en = 'This application is part of the exhibition Ontmoet de Oudegracht (Meet the Oudegracht). In 2027 the Oudegracht is 900 years old. The 1929 film was made by Polygoon. The film, texts and images come from Het Utrechts Archief. The film is silent; the sound of the water was added later. The shapes on the map are from OpenStreetMap (openstreetmap.org/copyright).' WHERE sleutel = 'colofon_applicatie';
UPDATE teksten SET tekst_en = 'Lars (LarsM.dev), Web Development student at Grafisch Lyceum Utrecht.' WHERE sleutel = 'colofon_maker';

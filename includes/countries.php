<?php
/**
 * Country datasets for realistic customer generation.
 *
 * Format legend for phone_formats / postcode_formats:
 *   # = random digit (0-9)
 *   A = random uppercase letter (A-Z)
 *
 * address_format placeholders:
 *   {n} = street number, {s} = street name, {t} = street type/suffix
 *
 * @package WooDemo_Orders
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return [

	/* ── United States ─────────────────────────────────────────── */
	'US' => [
		'name'               => 'United States',
		'male_first_names'   => [ 'James', 'Robert', 'John', 'Michael', 'David', 'William', 'Richard', 'Joseph', 'Thomas', 'Christopher', 'Daniel', 'Matthew', 'Anthony', 'Mark', 'Steven', 'Andrew', 'Brian', 'Kevin', 'Jason', 'Ryan' ],
		'female_first_names' => [ 'Mary', 'Patricia', 'Jennifer', 'Linda', 'Barbara', 'Elizabeth', 'Susan', 'Jessica', 'Sarah', 'Karen', 'Lisa', 'Nancy', 'Betty', 'Margaret', 'Sandra', 'Ashley', 'Emily', 'Donna', 'Michelle', 'Laura' ],
		'last_names'         => [ 'Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez', 'Anderson', 'Taylor', 'Thomas', 'Moore', 'Jackson', 'Martin', 'Lee', 'Thompson', 'White', 'Harris', 'Clark', 'Lewis', 'Robinson', 'Walker', 'Young' ],
		'cities'             => [ 'New York', 'Los Angeles', 'Chicago', 'Houston', 'Phoenix', 'Philadelphia', 'San Antonio', 'San Diego', 'Dallas', 'Austin', 'Denver', 'Seattle', 'Boston', 'Portland', 'Nashville' ],
		'states'             => [ 'AL', 'AK', 'AZ', 'AR', 'CA', 'CO', 'CT', 'DE', 'FL', 'GA', 'HI', 'ID', 'IL', 'IN', 'IA', 'KS', 'KY', 'LA', 'ME', 'MD', 'MA', 'MI', 'MN', 'MS', 'MO', 'MT', 'NE', 'NV', 'NH', 'NJ', 'NM', 'NY', 'NC', 'ND', 'OH', 'OK', 'OR', 'PA', 'RI', 'SC', 'SD', 'TN', 'TX', 'UT', 'VT', 'VA', 'WA', 'WV', 'WI', 'WY' ],
		'street_names'       => [ 'Main', 'Oak', 'Maple', 'Cedar', 'Elm', 'Pine', 'Washington', 'Lake', 'Hill', 'Sunset', 'Park', 'River', 'Spring', 'Highland', 'Forest' ],
		'street_suffixes'    => [ 'Street', 'Avenue', 'Boulevard', 'Drive', 'Lane', 'Court', 'Way', 'Place', 'Road', 'Circle' ],
		'address_format'     => '{n} {s} {t}',
		'phone_formats'      => [ '+1 (###) ###-####' ],
		'postcode_formats'   => [ '#####' ],
		'email_domains'      => [ 'gmail.com', 'yahoo.com', 'outlook.com', 'hotmail.com', 'icloud.com', 'aol.com', 'mail.com' ],
	],

	/* ── Canada ────────────────────────────────────────────────── */
	'CA' => [
		'name'               => 'Canada',
		'male_first_names'   => [ 'Liam', 'Noah', 'Oliver', 'James', 'William', 'Benjamin', 'Lucas', 'Henry', 'Ethan', 'Alexander', 'Jack', 'Jacob', 'Michael', 'Daniel', 'Logan', 'Owen', 'Samuel', 'Nathan', 'Thomas', 'Matthew' ],
		'female_first_names' => [ 'Olivia', 'Emma', 'Charlotte', 'Amelia', 'Sophia', 'Ava', 'Isabella', 'Mia', 'Evelyn', 'Harper', 'Ella', 'Abigail', 'Emily', 'Elizabeth', 'Sofia', 'Avery', 'Chloe', 'Lily', 'Grace', 'Nora' ],
		'last_names'         => [ 'Smith', 'Brown', 'Tremblay', 'Martin', 'Roy', 'Wilson', 'Gagnon', 'Taylor', 'Campbell', 'Anderson', 'Lee', 'Johnson', 'MacDonald', 'Leblanc', 'Cote', 'White', 'Murray', 'Reid', 'Scott', 'Fraser' ],
		'cities'             => [ 'Toronto', 'Montreal', 'Vancouver', 'Calgary', 'Edmonton', 'Ottawa', 'Winnipeg', 'Quebec City', 'Hamilton', 'Halifax', 'Victoria', 'London', 'Kitchener', 'Saskatoon', 'Regina' ],
		'states'             => [ 'ON', 'QC', 'BC', 'AB', 'MB', 'SK', 'NS', 'NB', 'NL', 'PE' ],
		'street_names'       => [ 'King', 'Queen', 'Main', 'Yonge', 'Dundas', 'Bloor', 'Front', 'Church', 'Bay', 'Lakeshore', 'Wellington', 'Maple', 'Victoria', 'Laurier', 'Bank' ],
		'street_suffixes'    => [ 'Street', 'Avenue', 'Boulevard', 'Drive', 'Road', 'Way', 'Crescent', 'Court', 'Place', 'Lane' ],
		'address_format'     => '{n} {s} {t}',
		'phone_formats'      => [ '+1 (###) ###-####' ],
		'postcode_formats'   => [ 'A#A #A#' ],
		'email_domains'      => [ 'gmail.com', 'yahoo.ca', 'outlook.com', 'hotmail.com', 'rogers.com', 'bell.net', 'shaw.ca' ],
	],

	/* ── United Kingdom ────────────────────────────────────────── */
	'GB' => [
		'name'               => 'United Kingdom',
		'male_first_names'   => [ 'Oliver', 'George', 'Arthur', 'Noah', 'Muhammad', 'Leo', 'Oscar', 'Harry', 'Archie', 'Jack', 'Henry', 'Charlie', 'Thomas', 'Freddie', 'Alfie', 'James', 'Edward', 'William', 'Alexander', 'Ethan' ],
		'female_first_names' => [ 'Olivia', 'Amelia', 'Isla', 'Ava', 'Ivy', 'Freya', 'Lily', 'Florence', 'Mia', 'Willow', 'Rosie', 'Sophie', 'Ella', 'Grace', 'Daisy', 'Sienna', 'Poppy', 'Emily', 'Phoebe', 'Isabella' ],
		'last_names'         => [ 'Smith', 'Jones', 'Williams', 'Taylor', 'Brown', 'Davies', 'Wilson', 'Evans', 'Thomas', 'Johnson', 'Roberts', 'Walker', 'Wright', 'Robinson', 'Thompson', 'White', 'Hughes', 'Edwards', 'Green', 'Hall', 'Lewis', 'Clarke', 'Wood', 'Harris', 'King' ],
		'cities'             => [ 'London', 'Birmingham', 'Manchester', 'Leeds', 'Liverpool', 'Bristol', 'Sheffield', 'Edinburgh', 'Glasgow', 'Cardiff', 'Nottingham', 'Newcastle', 'Brighton', 'Cambridge', 'Oxford' ],
		'states'             => [],
		'street_names'       => [ 'High', 'Church', 'Station', 'Victoria', 'Park', 'London', 'Manor', 'Mill', 'King', 'Queen', 'Green', 'New', 'Springfield', 'Chester', 'Bridge' ],
		'street_suffixes'    => [ 'Street', 'Road', 'Lane', 'Avenue', 'Close', 'Drive', 'Gardens', 'Crescent', 'Way', 'Terrace' ],
		'address_format'     => '{n} {s} {t}',
		'phone_formats'      => [ '+44 #### ######' ],
		'postcode_formats'   => [ 'A## #AA', 'AA# #AA', 'AA## #AA', 'A#A #AA' ],
		'email_domains'      => [ 'gmail.com', 'yahoo.co.uk', 'outlook.com', 'hotmail.co.uk', 'btinternet.com', 'sky.com', 'icloud.com' ],
	],

	/* ── Germany ───────────────────────────────────────────────── */
	'DE' => [
		'name'               => 'Germany',
		'male_first_names'   => [ 'Lukas', 'Leon', 'Maximilian', 'Paul', 'Felix', 'Elias', 'Jonas', 'Noah', 'Ben', 'Finn', 'Julian', 'Tim', 'Luca', 'David', 'Niklas', 'Alexander', 'Moritz', 'Philipp', 'Jan', 'Tom' ],
		'female_first_names' => [ 'Marie', 'Sophie', 'Maria', 'Anna', 'Emma', 'Mia', 'Hannah', 'Emilia', 'Lina', 'Lea', 'Clara', 'Johanna', 'Laura', 'Lena', 'Luisa', 'Katharina', 'Sarah', 'Julia', 'Lisa', 'Charlotte' ],
		'last_names'         => [ 'Mueller', 'Schmidt', 'Schneider', 'Fischer', 'Weber', 'Meyer', 'Wagner', 'Becker', 'Schulz', 'Hoffmann', 'Koch', 'Richter', 'Wolf', 'Klein', 'Neumann', 'Schwarz', 'Braun', 'Zimmermann', 'Hartmann', 'Krueger', 'Lange', 'Werner', 'Lehmann', 'Peters', 'Schaefer' ],
		'cities'             => [ 'Berlin', 'Hamburg', 'Munich', 'Cologne', 'Frankfurt', 'Stuttgart', 'Duesseldorf', 'Dortmund', 'Essen', 'Leipzig', 'Bremen', 'Dresden', 'Hannover', 'Nuremberg', 'Bonn' ],
		'states'             => [ 'BW', 'BY', 'BE', 'BB', 'HB', 'HH', 'HE', 'MV', 'NI', 'NW', 'RP', 'SL', 'SN', 'ST', 'SH', 'TH' ],
		'street_names'       => [ 'Haupt', 'Berliner', 'Schiller', 'Goethe', 'Bahnhof', 'Kirch', 'Wiesen', 'Wald', 'Berg', 'Schloss', 'Linden', 'Muehl', 'Rosen', 'Brunnen', 'Markt' ],
		'street_suffixes'    => [ 'straße', 'weg', 'gasse', 'platz', 'allee', 'ring' ],
		'address_format'     => '{s}{t} {n}',
		'phone_formats'      => [ '+49 ### #######', '+49 #### ######' ],
		'postcode_formats'   => [ '#####' ],
		'email_domains'      => [ 'gmail.com', 'web.de', 'gmx.de', 'outlook.de', 't-online.de', 'yahoo.de', 'freenet.de', 'posteo.de' ],
	],

	/* ── France ────────────────────────────────────────────────── */
	'FR' => [
		'name'               => 'France',
		'male_first_names'   => [ 'Gabriel', 'Louis', 'Raphael', 'Arthur', 'Jules', 'Hugo', 'Lucas', 'Adam', 'Liam', 'Nathan', 'Leo', 'Paul', 'Ethan', 'Alexandre', 'Thomas', 'Pierre', 'Antoine', 'Maxime', 'Nicolas', 'Mathieu' ],
		'female_first_names' => [ 'Emma', 'Jade', 'Louise', 'Ambre', 'Alice', 'Rose', 'Anna', 'Mia', 'Chloe', 'Lea', 'Manon', 'Camille', 'Marie', 'Sophie', 'Charlotte', 'Juliette', 'Margaux', 'Clara', 'Lucie', 'Pauline' ],
		'last_names'         => [ 'Martin', 'Bernard', 'Dubois', 'Thomas', 'Robert', 'Richard', 'Petit', 'Durand', 'Leroy', 'Moreau', 'Simon', 'Laurent', 'Lefebvre', 'Michel', 'Garcia', 'David', 'Bertrand', 'Roux', 'Vincent', 'Fournier', 'Morel', 'Girard', 'Andre', 'Mercier', 'Blanc' ],
		'cities'             => [ 'Paris', 'Marseille', 'Lyon', 'Toulouse', 'Nice', 'Nantes', 'Strasbourg', 'Montpellier', 'Bordeaux', 'Lille', 'Rennes', 'Reims', 'Dijon', 'Grenoble', 'Angers' ],
		'states'             => [],
		'street_names'       => [ 'de la Paix', 'Victor Hugo', 'de la Republique', 'Pasteur', 'du Commerce', 'des Fleurs', 'Jean Jaures', 'de la Gare', 'du Marechal Foch', 'Saint-Michel', 'du General de Gaulle', 'des Lilas', 'Voltaire', 'de la Liberte', 'du Pont' ],
		'street_suffixes'    => [ 'Rue', 'Avenue', 'Boulevard', 'Place', 'Allee', 'Impasse', 'Chemin' ],
		'address_format'     => '{n} {t} {s}',
		'phone_formats'      => [ '+33 # ## ## ## ##' ],
		'postcode_formats'   => [ '#####' ],
		'email_domains'      => [ 'gmail.com', 'orange.fr', 'free.fr', 'sfr.fr', 'laposte.net', 'yahoo.fr', 'outlook.fr', 'hotmail.fr' ],
	],

	/* ── Ukraine ───────────────────────────────────────────────── */
	'UA' => [
		'name'               => 'Ukraine',
		'male_first_names'   => [ 'Олександр', 'Дмитро', 'Андрій', 'Максим', 'Артем', 'Іван', 'Михайло', 'Сергій', 'Олег', 'Тарас', 'Богдан', 'Віталій', 'Ярослав', 'Євген', 'Роман', 'Микола', 'Володимир', 'Денис', 'Павло', 'Юрій' ],
		'female_first_names' => [ 'Олена', 'Наталія', 'Оксана', 'Марина', 'Ірина', 'Тетяна', 'Юлія', 'Світлана', 'Анна', 'Катерина', 'Вікторія', 'Дарина', 'Софія', 'Мария', 'Людмила', 'Галина', 'Аліна', 'Діана', 'Яна', 'Карина' ],
		'last_names'         => [ 'Шевченко', 'Бондаренко', 'Коваленко', 'Ковальчук', 'Мельник', 'Іваненко', 'Ткаченко', 'Кравченко', 'Олійник', 'Лисенко', 'Марченко', 'Сидоренко', 'Мороз', 'Петренко', 'Павленко', 'Гончаренко', 'Тимошенко', 'Савченко', 'Руденко', 'Кравчук', 'Поліщук', 'Козак', 'Гриценко', 'Бойко', 'Даниленко' ],
		'cities'             => [ 'Київ', 'Харків', 'Одеса', 'Дніпро', 'Львів', 'Запоріжжя', 'Вінниця', 'Полтава', 'Чернігів', 'Черкаси', 'Хмельницький', 'Івано-Франківськ', 'Тернопіль', 'Рівне', 'Ужгород' ],
		'states'             => [],
		'street_names'       => [ 'Шевченка', 'Лесі Українки', 'Франка', 'Грушевського', 'Хрещатик', 'Соборна', 'Центральна', 'Садова', 'Героїв', 'Незалежності', 'Миру', 'Перемоги', 'Квіткова', 'Набережна', 'Сонячна' ],
		'street_suffixes'    => [ 'вул.', 'просп.', 'пров.', 'бульв.' ],
		'address_format'     => '{t} {s}, {n}',
		'phone_formats'      => [ '+380 ## ### ## ##' ],
		'postcode_formats'   => [ '#####' ],
		'email_domains'      => [ 'gmail.com', 'ukr.net', 'i.ua', 'meta.ua', 'outlook.com', 'yahoo.com', 'icloud.com' ],
		'romanize'           => true,
	],

	/* ── Poland ────────────────────────────────────────────────── */
	'PL' => [
		'name'               => 'Poland',
		'male_first_names'   => [ 'Jan', 'Andrzej', 'Piotr', 'Krzysztof', 'Tomasz', 'Pawel', 'Michal', 'Marcin', 'Marek', 'Grzegorz', 'Jakub', 'Adam', 'Lukasz', 'Rafal', 'Wojciech', 'Kamil', 'Mateusz', 'Dawid', 'Filip', 'Bartosz' ],
		'female_first_names' => [ 'Anna', 'Maria', 'Katarzyna', 'Malgorzata', 'Agnieszka', 'Barbara', 'Ewa', 'Krystyna', 'Monika', 'Dorota', 'Joanna', 'Magdalena', 'Natalia', 'Justyna', 'Aleksandra', 'Karolina', 'Patrycja', 'Weronika', 'Sylwia', 'Paulina' ],
		'last_names'         => [ 'Nowak', 'Kowalski', 'Wisniewski', 'Wojciechowski', 'Kowalczyk', 'Kaminski', 'Lewandowski', 'Zielinski', 'Szymanski', 'Wozniak', 'Dabrowski', 'Kozlowski', 'Jankowski', 'Mazur', 'Wojcik', 'Kwiatkowski', 'Krawczyk', 'Piotrowski', 'Grabowski', 'Pawlowski' ],
		'cities'             => [ 'Warsaw', 'Krakow', 'Lodz', 'Wroclaw', 'Poznan', 'Gdansk', 'Szczecin', 'Bydgoszcz', 'Lublin', 'Bialystok', 'Katowice', 'Torun', 'Radom', 'Kielce', 'Olsztyn' ],
		'states'             => [],
		'street_names'       => [ 'Glowna', 'Kosciuszki', 'Mickiewicza', 'Slowackiego', 'Pilsudskiego', 'Sienkiewicza', 'Kopernika', 'Dluga', 'Ogrodowa', 'Kwiatowa', 'Polna', 'Lesna', 'Lipowa', 'Brzozowa', 'Parkowa' ],
		'street_suffixes'    => [ 'ul.', 'al.', 'pl.' ],
		'address_format'     => '{t} {s} {n}',
		'phone_formats'      => [ '+48 ### ### ###' ],
		'postcode_formats'   => [ '##-###' ],
		'email_domains'      => [ 'gmail.com', 'wp.pl', 'onet.pl', 'interia.pl', 'o2.pl', 'outlook.com', 'yahoo.com', 'poczta.fm' ],
	],

	/* ── Spain ─────────────────────────────────────────────────── */
	'ES' => [
		'name'               => 'Spain',
		'male_first_names'   => [ 'Antonio', 'Manuel', 'Jose', 'Francisco', 'David', 'Juan', 'Carlos', 'Javier', 'Daniel', 'Miguel', 'Rafael', 'Pedro', 'Pablo', 'Alejandro', 'Angel', 'Sergio', 'Fernando', 'Jorge', 'Alberto', 'Luis' ],
		'female_first_names' => [ 'Maria', 'Carmen', 'Ana', 'Laura', 'Isabel', 'Marta', 'Cristina', 'Lucia', 'Elena', 'Pilar', 'Rosa', 'Sara', 'Paula', 'Beatriz', 'Rocio', 'Patricia', 'Andrea', 'Raquel', 'Sandra', 'Silvia' ],
		'last_names'         => [ 'Garcia', 'Rodriguez', 'Martinez', 'Lopez', 'Gonzalez', 'Hernandez', 'Perez', 'Sanchez', 'Ramirez', 'Torres', 'Flores', 'Rivera', 'Gomez', 'Diaz', 'Moreno', 'Jimenez', 'Ruiz', 'Alvarez', 'Munoz', 'Romero', 'Navarro', 'Dominguez', 'Gil', 'Vazquez', 'Serrano' ],
		'cities'             => [ 'Madrid', 'Barcelona', 'Valencia', 'Seville', 'Zaragoza', 'Malaga', 'Murcia', 'Palma', 'Bilbao', 'Alicante', 'Cordoba', 'Valladolid', 'Vigo', 'Granada', 'Oviedo' ],
		'states'             => [],
		'street_names'       => [ 'Mayor', 'Real', 'de la Paz', 'de la Libertad', 'San Juan', 'del Sol', 'de Cervantes', 'de Goya', 'de la Cruz', 'Nueva', 'del Pilar', 'de la Fuente', 'de los Olmos', 'de San Miguel', 'del Castillo' ],
		'street_suffixes'    => [ 'Calle', 'Avenida', 'Plaza', 'Paseo', 'Carrera' ],
		'address_format'     => '{t} {s}, {n}',
		'phone_formats'      => [ '+34 ### ### ###' ],
		'postcode_formats'   => [ '#####' ],
		'email_domains'      => [ 'gmail.com', 'hotmail.es', 'yahoo.es', 'outlook.es', 'telefonica.net', 'movistar.es', 'icloud.com' ],
	],

	/* ── Italy ─────────────────────────────────────────────────── */
	'IT' => [
		'name'               => 'Italy',
		'male_first_names'   => [ 'Marco', 'Giuseppe', 'Giovanni', 'Antonio', 'Luigi', 'Francesco', 'Andrea', 'Alessandro', 'Luca', 'Stefano', 'Roberto', 'Paolo', 'Davide', 'Matteo', 'Simone', 'Lorenzo', 'Fabio', 'Riccardo', 'Nicola', 'Tommaso' ],
		'female_first_names' => [ 'Maria', 'Giulia', 'Francesca', 'Anna', 'Sara', 'Laura', 'Valentina', 'Chiara', 'Elena', 'Alessia', 'Marta', 'Giorgia', 'Silvia', 'Roberta', 'Claudia', 'Elisa', 'Federica', 'Martina', 'Sofia', 'Alice' ],
		'last_names'         => [ 'Rossi', 'Russo', 'Ferrari', 'Esposito', 'Bianchi', 'Romano', 'Colombo', 'Ricci', 'Marino', 'Greco', 'Bruno', 'Gallo', 'Conti', 'De Luca', 'Mancini', 'Costa', 'Giordano', 'Rizzo', 'Lombardi', 'Moretti', 'Barbieri', 'Fontana', 'Santoro', 'Mariani', 'Rinaldi' ],
		'cities'             => [ 'Rome', 'Milan', 'Naples', 'Turin', 'Palermo', 'Genoa', 'Bologna', 'Florence', 'Bari', 'Catania', 'Venice', 'Verona', 'Padua', 'Trieste', 'Brescia' ],
		'states'             => [],
		'street_names'       => [ 'Roma', 'Garibaldi', 'Dante', 'Mazzini', 'Cavour', 'Vittorio Emanuele', 'Nazionale', 'della Repubblica', 'dei Mille', 'XX Settembre', 'Matteotti', 'Verdi', 'Marconi', 'Gramsci', 'Europa' ],
		'street_suffixes'    => [ 'Via', 'Viale', 'Piazza', 'Corso', 'Vicolo', 'Largo' ],
		'address_format'     => '{t} {s}, {n}',
		'phone_formats'      => [ '+39 ### ### ####' ],
		'postcode_formats'   => [ '#####' ],
		'email_domains'      => [ 'gmail.com', 'libero.it', 'yahoo.it', 'hotmail.it', 'outlook.it', 'virgilio.it', 'tiscali.it', 'alice.it' ],
	],

	/* ── Netherlands ───────────────────────────────────────────── */
	'NL' => [
		'name'               => 'Netherlands',
		'male_first_names'   => [ 'Daan', 'Sem', 'Lucas', 'Levi', 'Finn', 'Milan', 'Noah', 'Lars', 'Luuk', 'Jesse', 'Thomas', 'Tim', 'Bram', 'Sven', 'Jan', 'Pieter', 'Joost', 'Martijn', 'Bas', 'Ruben' ],
		'female_first_names' => [ 'Emma', 'Sophie', 'Julia', 'Anna', 'Sanne', 'Lisa', 'Lotte', 'Eva', 'Mila', 'Fleur', 'Iris', 'Noa', 'Tessa', 'Sarah', 'Eline', 'Femke', 'Roos', 'Demi', 'Amber', 'Nina' ],
		'last_names'         => [ 'De Jong', 'Jansen', 'De Vries', 'Van den Berg', 'Van Dijk', 'Bakker', 'Janssen', 'Visser', 'Smit', 'Meijer', 'De Boer', 'Mulder', 'De Groot', 'Bos', 'Vos', 'Peters', 'Hendriks', 'Van Leeuwen', 'Dekker', 'Brouwer' ],
		'cities'             => [ 'Amsterdam', 'Rotterdam', 'The Hague', 'Utrecht', 'Eindhoven', 'Groningen', 'Tilburg', 'Almere', 'Breda', 'Nijmegen', 'Arnhem', 'Haarlem', 'Enschede', 'Leiden', 'Maastricht' ],
		'states'             => [],
		'street_names'       => [ 'Kerk', 'Dorps', 'Station', 'Moolen', 'Berg', 'Linde', 'Bos', 'Park', 'Kastanje', 'Beek', 'Brink', 'Dijk', 'Haven', 'Heide', 'Vijver' ],
		'street_suffixes'    => [ 'straat', 'laan', 'weg', 'plein', 'gracht', 'kade', 'singel' ],
		'address_format'     => '{s}{t} {n}',
		'phone_formats'      => [ '+31 6 ########' ],
		'postcode_formats'   => [ '#### AA' ],
		'email_domains'      => [ 'gmail.com', 'hotmail.nl', 'outlook.nl', 'ziggo.nl', 'kpnmail.nl', 'live.nl', 'yahoo.com' ],
	],

	/* ── Australia ─────────────────────────────────────────────── */
	'AU' => [
		'name'               => 'Australia',
		'male_first_names'   => [ 'Oliver', 'Noah', 'Jack', 'William', 'Leo', 'Liam', 'Henry', 'Charlie', 'Thomas', 'James', 'Ethan', 'Lucas', 'Mason', 'Alexander', 'Cooper', 'Lachlan', 'Archer', 'Harrison', 'Oscar', 'Hunter' ],
		'female_first_names' => [ 'Charlotte', 'Amelia', 'Olivia', 'Isla', 'Mia', 'Ava', 'Grace', 'Willow', 'Harper', 'Chloe', 'Ella', 'Sophie', 'Zoe', 'Emily', 'Lily', 'Matilda', 'Ruby', 'Scarlett', 'Sienna', 'Ivy' ],
		'last_names'         => [ 'Smith', 'Jones', 'Williams', 'Brown', 'Wilson', 'Taylor', 'Anderson', 'Thomas', 'Jackson', 'White', 'Harris', 'Martin', 'Thompson', 'Robinson', 'Clark', 'Walker', 'Mitchell', 'Ryan', 'Campbell', 'Kelly' ],
		'cities'             => [ 'Sydney', 'Melbourne', 'Brisbane', 'Perth', 'Adelaide', 'Gold Coast', 'Canberra', 'Newcastle', 'Hobart', 'Darwin', 'Cairns', 'Geelong', 'Wollongong', 'Townsville', 'Toowoomba' ],
		'states'             => [ 'NSW', 'VIC', 'QLD', 'WA', 'SA', 'TAS', 'ACT', 'NT' ],
		'street_names'       => [ 'George', 'King', 'Queen', 'Station', 'Park', 'Church', 'Victoria', 'Albert', 'William', 'Elizabeth', 'Smith', 'High', 'Main', 'Bridge', 'Oxford' ],
		'street_suffixes'    => [ 'Street', 'Road', 'Avenue', 'Drive', 'Close', 'Court', 'Crescent', 'Place', 'Lane', 'Way' ],
		'address_format'     => '{n} {s} {t}',
		'phone_formats'      => [ '+61 4## ### ###' ],
		'postcode_formats'   => [ '####' ],
		'email_domains'      => [ 'gmail.com', 'outlook.com.au', 'yahoo.com.au', 'hotmail.com.au', 'bigpond.com', 'optusnet.com.au', 'icloud.com' ],
	],

	/* ── Brazil ────────────────────────────────────────────────── */
	'BR' => [
		'name'               => 'Brazil',
		'male_first_names'   => [ 'Miguel', 'Arthur', 'Bernardo', 'Heitor', 'Davi', 'Lorenzo', 'Theo', 'Pedro', 'Gabriel', 'Enzo', 'Matheus', 'Lucas', 'Rafael', 'Fernando', 'Carlos', 'Bruno', 'Diego', 'Ricardo', 'Marcos', 'Andre' ],
		'female_first_names' => [ 'Helena', 'Alice', 'Laura', 'Valentina', 'Maria', 'Sophia', 'Isabella', 'Manuela', 'Luisa', 'Beatriz', 'Camila', 'Ana', 'Juliana', 'Fernanda', 'Patricia', 'Leticia', 'Larissa', 'Gabriela', 'Carolina', 'Renata' ],
		'last_names'         => [ 'Silva', 'Santos', 'Oliveira', 'Souza', 'Rodrigues', 'Ferreira', 'Alves', 'Pereira', 'Lima', 'Gomes', 'Costa', 'Ribeiro', 'Martins', 'Carvalho', 'Araujo', 'Melo', 'Barbosa', 'Nascimento', 'Moreira', 'Nunes' ],
		'cities'             => [ 'Sao Paulo', 'Rio de Janeiro', 'Brasilia', 'Salvador', 'Fortaleza', 'Belo Horizonte', 'Curitiba', 'Recife', 'Manaus', 'Porto Alegre', 'Goiania', 'Belem', 'Campinas', 'Florianopolis', 'Vitoria' ],
		'states'             => [ 'SP', 'RJ', 'MG', 'BA', 'PR', 'RS', 'PE', 'CE', 'PA', 'SC', 'GO', 'AM', 'ES', 'DF', 'MT' ],
		'street_names'       => [ 'das Flores', 'da Paz', 'Brasil', 'Sao Paulo', 'Principal', 'Presidente Vargas', 'Santos Dumont', 'Tiradentes', 'da Liberdade', 'do Comercio', 'Independencia', 'Rio Branco', 'XV de Novembro', 'Sete de Setembro', 'da Consolacao' ],
		'street_suffixes'    => [ 'Rua', 'Avenida', 'Travessa', 'Praca', 'Alameda' ],
		'address_format'     => '{t} {s}, {n}',
		'phone_formats'      => [ '+55 ## #####-####' ],
		'postcode_formats'   => [ '#####-###' ],
		'email_domains'      => [ 'gmail.com', 'hotmail.com', 'outlook.com', 'yahoo.com.br', 'uol.com.br', 'bol.com.br', 'terra.com.br', 'ig.com.br' ],
	],

	/* ── Japan ─────────────────────────────────────────────────── */
	'JP' => [
		'name'               => 'Japan',
		'male_first_names'   => [ 'Haruto', 'Yuto', 'Sota', 'Riku', 'Haruki', 'Hinata', 'Yuki', 'Hayato', 'Ren', 'Takumi', 'Kaito', 'Sora', 'Minato', 'Aoi', 'Shun', 'Daiki', 'Kenta', 'Ryota', 'Kenji', 'Taro' ],
		'female_first_names' => [ 'Hina', 'Yui', 'Mio', 'Sakura', 'Ichika', 'Akari', 'Rio', 'Yuna', 'Koharu', 'Mei', 'Aoi', 'Saki', 'Riko', 'Yuki', 'Hana', 'Rin', 'Miyu', 'Mana', 'Kanon', 'Emi' ],
		'last_names'         => [ 'Sato', 'Suzuki', 'Takahashi', 'Tanaka', 'Watanabe', 'Ito', 'Yamamoto', 'Nakamura', 'Kobayashi', 'Kato', 'Yoshida', 'Yamada', 'Sasaki', 'Yamaguchi', 'Matsumoto', 'Inoue', 'Kimura', 'Shimizu', 'Hayashi', 'Saito' ],
		'cities'             => [ 'Tokyo', 'Osaka', 'Yokohama', 'Nagoya', 'Sapporo', 'Kobe', 'Kyoto', 'Fukuoka', 'Kawasaki', 'Hiroshima', 'Sendai', 'Chiba', 'Niigata', 'Shizuoka', 'Okayama' ],
		'states'             => [],
		'street_names'       => [ 'Shibuya', 'Shinjuku', 'Ginza', 'Aoyama', 'Roppongi', 'Akasaka', 'Meguro', 'Ueno', 'Ikebukuro', 'Nakano', 'Kichijoji', 'Ebisu', 'Daikanyama', 'Azabu', 'Nihonbashi' ],
		'street_suffixes'    => [ '' ],
		'address_format'     => '{s} {n}-#-#',
		'phone_formats'      => [ '+81 ##-####-####' ],
		'postcode_formats'   => [ '###-####' ],
		'email_domains'      => [ 'gmail.com', 'yahoo.co.jp', 'outlook.jp', 'docomo.ne.jp', 'ezweb.ne.jp', 'softbank.ne.jp', 'icloud.com' ],
	],

	/* ── Czech Republic ────────────────────────────────────────── */
	'CZ' => [
		'name'               => 'Czech Republic',
		'male_first_names'   => [ 'Jan', 'Petr', 'Tomas', 'Martin', 'Jakub', 'David', 'Lukas', 'Filip', 'Ondrej', 'Vojtech', 'Adam', 'Matej', 'Daniel', 'Michal', 'Marek', 'Pavel', 'Josef', 'Karel', 'Radek', 'Ales' ],
		'female_first_names' => [ 'Tereza', 'Anna', 'Eliska', 'Karolina', 'Adela', 'Barbora', 'Katerina', 'Lucie', 'Veronika', 'Natalie', 'Marketa', 'Eva', 'Jana', 'Petra', 'Marie', 'Michaela', 'Simona', 'Monika', 'Kristyna', 'Lenka' ],
		'last_names'         => [ 'Novak', 'Svoboda', 'Novotny', 'Dvorak', 'Cerny', 'Prochazka', 'Kucera', 'Vesely', 'Horak', 'Nemec', 'Marek', 'Pospisil', 'Hajek', 'Jelinek', 'Kral', 'Ruzicka', 'Benes', 'Fiala', 'Sedlacek', 'Kolar' ],
		'cities'             => [ 'Prague', 'Brno', 'Ostrava', 'Plzen', 'Liberec', 'Olomouc', 'Hradec Kralove', 'Ceske Budejovice', 'Usti nad Labem', 'Pardubice', 'Zlin', 'Havirov', 'Kladno', 'Most', 'Karlovy Vary' ],
		'states'             => [],
		'street_names'       => [ 'Hlavni', 'Namesti Miru', 'Husova', 'Masarykova', 'Palackeho', 'Sokolska', 'Revolucni', 'Narodni', 'Vodickova', 'Vinohradska', 'Karlova', 'Nerudova', 'Celetna', 'Dlouha', 'Siroka' ],
		'street_suffixes'    => [ '' ],
		'address_format'     => '{s} {n}',
		'phone_formats'      => [ '+420 ### ### ###' ],
		'postcode_formats'   => [ '### ##' ],
		'email_domains'      => [ 'gmail.com', 'seznam.cz', 'centrum.cz', 'email.cz', 'outlook.cz', 'volny.cz', 'post.cz' ],
	],

	/* ── Austria ───────────────────────────────────────────────── */
	'AT' => [
		'name'               => 'Austria',
		'male_first_names'   => [ 'Lukas', 'Tobias', 'David', 'Felix', 'Maximilian', 'Paul', 'Jonas', 'Julian', 'Simon', 'Alexander', 'Florian', 'Moritz', 'Sebastian', 'Leon', 'Elias', 'Daniel', 'Michael', 'Thomas', 'Matthias', 'Jakob' ],
		'female_first_names' => [ 'Anna', 'Sophie', 'Marie', 'Emma', 'Lena', 'Laura', 'Mia', 'Leonie', 'Hannah', 'Sarah', 'Julia', 'Valentina', 'Lisa', 'Katharina', 'Clara', 'Sophia', 'Helena', 'Emilia', 'Johanna', 'Nina' ],
		'last_names'         => [ 'Gruber', 'Huber', 'Bauer', 'Wagner', 'Mueller', 'Pichler', 'Steiner', 'Moser', 'Mayer', 'Hofer', 'Berger', 'Fuchs', 'Leitner', 'Fischer', 'Weber', 'Schmid', 'Winkler', 'Maier', 'Wolf', 'Brunner' ],
		'cities'             => [ 'Vienna', 'Graz', 'Linz', 'Salzburg', 'Innsbruck', 'Klagenfurt', 'Wels', 'Villach', 'St. Polten', 'Dornbirn', 'Wiener Neustadt', 'Steyr', 'Feldkirch', 'Bregenz', 'Leonding' ],
		'states'             => [],
		'street_names'       => [ 'Haupt', 'Wiener', 'Bahnhof', 'Kirchen', 'Schul', 'Feld', 'Wald', 'Berg', 'Markt', 'Graben', 'Ring', 'Linden', 'Schloss', 'Garten', 'Muehl' ],
		'street_suffixes'    => [ 'straße', 'gasse', 'weg', 'platz', 'ring' ],
		'address_format'     => '{s}{t} {n}',
		'phone_formats'      => [ '+43 ### #######' ],
		'postcode_formats'   => [ '####' ],
		'email_domains'      => [ 'gmail.com', 'gmx.at', 'aon.at', 'outlook.com', 'yahoo.com', 'chello.at', 'icloud.com' ],
	],

	/* ── Sweden ────────────────────────────────────────────────── */
	'SE' => [
		'name'               => 'Sweden',
		'male_first_names'   => [ 'William', 'Lucas', 'Liam', 'Oliver', 'Hugo', 'Oscar', 'Adam', 'Elias', 'Noah', 'Alexander', 'Erik', 'Lars', 'Anders', 'Johan', 'Karl', 'Nils', 'Gustav', 'Axel', 'Viktor', 'Emil' ],
		'female_first_names' => [ 'Alice', 'Maja', 'Elsa', 'Ella', 'Wilma', 'Olivia', 'Astrid', 'Ebba', 'Alma', 'Saga', 'Freja', 'Vera', 'Selma', 'Stella', 'Klara', 'Linnea', 'Agnes', 'Elin', 'Isabella', 'Molly' ],
		'last_names'         => [ 'Andersson', 'Johansson', 'Karlsson', 'Nilsson', 'Eriksson', 'Larsson', 'Olsson', 'Persson', 'Svensson', 'Gustafsson', 'Pettersson', 'Jonsson', 'Jansson', 'Hansson', 'Bengtsson', 'Lindberg', 'Lindqvist', 'Lindgren', 'Berg', 'Bergstrom' ],
		'cities'             => [ 'Stockholm', 'Gothenburg', 'Malmo', 'Uppsala', 'Linkoping', 'Vasteras', 'Orebro', 'Norrkoping', 'Helsingborg', 'Jonkoping', 'Umea', 'Lund', 'Gavle', 'Sodertalje', 'Boras' ],
		'states'             => [],
		'street_names'       => [ 'Stor', 'Kungs', 'Drottning', 'Vaster', 'Oster', 'Norr', 'Soder', 'Birger Jarls', 'Svea', 'Strand', 'Park', 'Skol', 'Kyrk', 'Hamn', 'Torg' ],
		'street_suffixes'    => [ 'gatan', 'vagen', 'stigen', 'vag', 'gata' ],
		'address_format'     => '{s}{t} {n}',
		'phone_formats'      => [ '+46 ## ### ## ##' ],
		'postcode_formats'   => [ '### ##' ],
		'email_domains'      => [ 'gmail.com', 'outlook.com', 'hotmail.se', 'yahoo.se', 'telia.com', 'live.se', 'icloud.com' ],
	],

	/* ── Portugal ──────────────────────────────────────────────── */
	'PT' => [
		'name'               => 'Portugal',
		'male_first_names'   => [ 'Joao', 'Tiago', 'Diogo', 'Pedro', 'Miguel', 'Rodrigo', 'Rafael', 'Bernardo', 'Afonso', 'Guilherme', 'Francisco', 'Tomas', 'Andre', 'Luis', 'Bruno', 'Hugo', 'Daniel', 'Ricardo', 'Nuno', 'Paulo' ],
		'female_first_names' => [ 'Maria', 'Ana', 'Beatriz', 'Ines', 'Leonor', 'Mariana', 'Matilde', 'Carolina', 'Sofia', 'Francisca', 'Sara', 'Daniela', 'Rita', 'Catarina', 'Marta', 'Diana', 'Joana', 'Raquel', 'Teresa', 'Clara' ],
		'last_names'         => [ 'Silva', 'Santos', 'Ferreira', 'Pereira', 'Oliveira', 'Costa', 'Rodrigues', 'Martins', 'Sousa', 'Fernandes', 'Goncalves', 'Lopes', 'Marques', 'Almeida', 'Ribeiro', 'Nunes', 'Carvalho', 'Pinto', 'Teixeira', 'Mendes' ],
		'cities'             => [ 'Lisbon', 'Porto', 'Braga', 'Coimbra', 'Faro', 'Aveiro', 'Funchal', 'Setubal', 'Viseu', 'Evora', 'Leiria', 'Guimaraes', 'Viana do Castelo', 'Vila Real', 'Braganca' ],
		'states'             => [],
		'street_names'       => [ 'da Liberdade', 'dos Aliados', 'de Santa Catarina', 'Augusta', 'do Comercio', 'da Republica', 'dos Clerigos', 'de Cedofeita', 'de Dom Joao', 'Nova', 'do Almada', 'das Flores', 'do Ouro', 'de Sao Bento', 'do Carmo' ],
		'street_suffixes'    => [ 'Rua', 'Avenida', 'Travessa', 'Praca', 'Largo' ],
		'address_format'     => '{t} {s}, {n}',
		'phone_formats'      => [ '+351 ### ### ###' ],
		'postcode_formats'   => [ '####-###' ],
		'email_domains'      => [ 'gmail.com', 'sapo.pt', 'outlook.pt', 'hotmail.com', 'yahoo.com', 'clix.pt', 'mail.pt' ],
	],

	/* ── Mexico ────────────────────────────────────────────────── */
	'MX' => [
		'name'               => 'Mexico',
		'male_first_names'   => [ 'Santiago', 'Mateo', 'Sebastian', 'Leonardo', 'Matias', 'Emiliano', 'Diego', 'Miguel', 'Daniel', 'Alejandro', 'Carlos', 'Juan', 'Jose', 'Luis', 'Fernando', 'Roberto', 'Ricardo', 'Angel', 'Oscar', 'Eduardo' ],
		'female_first_names' => [ 'Sofia', 'Valentina', 'Regina', 'Camila', 'Maria', 'Fernanda', 'Ximena', 'Renata', 'Isabella', 'Mariana', 'Gabriela', 'Daniela', 'Andrea', 'Paola', 'Natalia', 'Ana', 'Alejandra', 'Lucia', 'Karen', 'Monica' ],
		'last_names'         => [ 'Hernandez', 'Garcia', 'Martinez', 'Lopez', 'Gonzalez', 'Rodriguez', 'Perez', 'Sanchez', 'Ramirez', 'Cruz', 'Flores', 'Gomez', 'Morales', 'Diaz', 'Reyes', 'Torres', 'Gutierrez', 'Ruiz', 'Mendoza', 'Aguilar' ],
		'cities'             => [ 'Mexico City', 'Guadalajara', 'Monterrey', 'Puebla', 'Tijuana', 'Cancun', 'Merida', 'Leon', 'Queretaro', 'Toluca', 'Chihuahua', 'Oaxaca', 'Morelia', 'Aguascalientes', 'San Luis Potosi' ],
		'states'             => [],
		'street_names'       => [ 'Reforma', 'Juarez', 'Independencia', 'Hidalgo', 'Morelos', 'Madero', 'Constitucion', 'de la Paz', 'de las Flores', '5 de Mayo', '16 de Septiembre', 'Insurgentes', 'Revolucion', 'Vicente Guerrero', 'Cuauhtemoc' ],
		'street_suffixes'    => [ 'Calle', 'Avenida', 'Boulevard', 'Calzada', 'Andador' ],
		'address_format'     => '{t} {s} {n}',
		'phone_formats'      => [ '+52 ## #### ####' ],
		'postcode_formats'   => [ '#####' ],
		'email_domains'      => [ 'gmail.com', 'hotmail.com', 'outlook.com', 'yahoo.com.mx', 'prodigy.net.mx', 'live.com.mx', 'icloud.com' ],
	],

	/* ── Turkey ────────────────────────────────────────────────── */
	'TR' => [
		'name'               => 'Turkey',
		'male_first_names'   => [ 'Yusuf', 'Eymen', 'Omer', 'Emir', 'Mustafa', 'Ali', 'Ahmet', 'Mehmet', 'Burak', 'Emre', 'Kerem', 'Berk', 'Kaan', 'Arda', 'Mert', 'Can', 'Cem', 'Deniz', 'Hakan', 'Serkan' ],
		'female_first_names' => [ 'Zeynep', 'Elif', 'Defne', 'Ecrin', 'Azra', 'Ayse', 'Fatma', 'Merve', 'Selin', 'Ebru', 'Derya', 'Yagmur', 'Nisa', 'Beyza', 'Cemre', 'Ece', 'Irem', 'Busra', 'Esra', 'Dilara' ],
		'last_names'         => [ 'Yilmaz', 'Kaya', 'Demir', 'Celik', 'Sahin', 'Yildiz', 'Yildirim', 'Ozturk', 'Aydin', 'Ozdemir', 'Arslan', 'Dogan', 'Kilic', 'Aslan', 'Cetin', 'Koc', 'Kurt', 'Ozkan', 'Polat', 'Erdogan' ],
		'cities'             => [ 'Istanbul', 'Ankara', 'Izmir', 'Bursa', 'Antalya', 'Adana', 'Konya', 'Gaziantep', 'Mersin', 'Kayseri', 'Eskisehir', 'Trabzon', 'Samsun', 'Denizli', 'Malatya' ],
		'states'             => [],
		'street_names'       => [ 'Ataturk', 'Cumhuriyet', 'Istiklal', 'Hurriyet', 'Fevzi Cakmak', 'Barbaros', 'Fatih', 'Gazi', 'Inonu', 'Vatan', 'Millet', 'Bahar', 'Gul', 'Lale', 'Sahil' ],
		'street_suffixes'    => [ 'Caddesi', 'Sokak', 'Bulvari' ],
		'address_format'     => '{s} {t} No:{n}',
		'phone_formats'      => [ '+90 ### ### ## ##' ],
		'postcode_formats'   => [ '#####' ],
		'email_domains'      => [ 'gmail.com', 'hotmail.com', 'outlook.com.tr', 'yahoo.com', 'yandex.com.tr', 'mynet.com', 'turk.net' ],
	],

	/* ── Romania ───────────────────────────────────────────────── */
	'RO' => [
		'name'               => 'Romania',
		'male_first_names'   => [ 'Andrei', 'Alexandru', 'David', 'Stefan', 'Gabriel', 'Mihai', 'Daniel', 'Ionut', 'Cristian', 'Adrian', 'Bogdan', 'Marius', 'Razvan', 'Vlad', 'Florin', 'Dragos', 'Catalin', 'Robert', 'Alin', 'Cosmin' ],
		'female_first_names' => [ 'Maria', 'Elena', 'Ana', 'Andreea', 'Alexandra', 'Ioana', 'Gabriela', 'Cristina', 'Mihaela', 'Sofia', 'Diana', 'Laura', 'Raluca', 'Alina', 'Simona', 'Roxana', 'Denisa', 'Monica', 'Madalina', 'Teodora' ],
		'last_names'         => [ 'Popa', 'Popescu', 'Ionescu', 'Dumitru', 'Stan', 'Stoica', 'Gheorghe', 'Rusu', 'Munteanu', 'Matei', 'Constantin', 'Serban', 'Dinu', 'Marin', 'Tudor', 'Mihai', 'Radu', 'Florea', 'Dragomir', 'Lazar' ],
		'cities'             => [ 'Bucharest', 'Cluj-Napoca', 'Timisoara', 'Iasi', 'Constanta', 'Craiova', 'Brasov', 'Galati', 'Ploiesti', 'Oradea', 'Braila', 'Arad', 'Pitesti', 'Sibiu', 'Targu Mures' ],
		'states'             => [],
		'street_names'       => [ 'Mihai Eminescu', 'Nicolae Balcescu', 'Stefan cel Mare', 'Victoriei', 'Libertatii', 'Republicii', 'Unirii', 'Independentei', 'Decebal', 'Traian', 'Dacia', 'Primaverii', 'Trandafirilor', 'Lalelelor', 'Rozelor' ],
		'street_suffixes'    => [ 'Strada', 'Bulevardul', 'Aleea', 'Calea', 'Piata' ],
		'address_format'     => '{t} {s}, nr. {n}',
		'phone_formats'      => [ '+40 7## ### ###' ],
		'postcode_formats'   => [ '######' ],
		'email_domains'      => [ 'gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com', 'mail.com', 'rdslink.ro', 'clicknet.ro' ],
	],

	/* ── Switzerland ───────────────────────────────────────────── */
	'CH' => [
		'name'               => 'Switzerland',
		'male_first_names'   => [ 'Noah', 'Liam', 'Matteo', 'Luca', 'Elias', 'Gabriel', 'Leon', 'Louis', 'David', 'Samuel', 'Jonas', 'Ben', 'Julian', 'Nico', 'Tim', 'Rafael', 'Leandro', 'Finn', 'Alexander', 'Jan' ],
		'female_first_names' => [ 'Mia', 'Emma', 'Emilia', 'Lena', 'Sofia', 'Elena', 'Mila', 'Lea', 'Anna', 'Lara', 'Julia', 'Valentina', 'Ella', 'Laura', 'Nora', 'Sara', 'Olivia', 'Lia', 'Alina', 'Nina' ],
		'last_names'         => [ 'Mueller', 'Meier', 'Schmid', 'Keller', 'Weber', 'Huber', 'Schneider', 'Meyer', 'Steiner', 'Fischer', 'Gerber', 'Brunner', 'Baumann', 'Frei', 'Zimmermann', 'Moser', 'Widmer', 'Wyss', 'Baumann', 'Graf' ],
		'cities'             => [ 'Zurich', 'Geneva', 'Basel', 'Bern', 'Lausanne', 'Winterthur', 'Lucerne', 'St. Gallen', 'Lugano', 'Biel', 'Thun', 'Fribourg', 'Schaffhausen', 'Chur', 'Neuchatel' ],
		'states'             => [],
		'street_names'       => [ 'Bahn', 'Haupt', 'Kirch', 'Schul', 'Dorf', 'Markt', 'Berg', 'Linden', 'See', 'Wald', 'Rosen', 'Bahnhof', 'Zurich', 'Bern', 'Basel' ],
		'street_suffixes'    => [ 'strasse', 'weg', 'gasse', 'platz' ],
		'address_format'     => '{s}{t} {n}',
		'phone_formats'      => [ '+41 ## ### ## ##' ],
		'postcode_formats'   => [ '####' ],
		'email_domains'      => [ 'gmail.com', 'bluewin.ch', 'gmx.ch', 'outlook.com', 'yahoo.com', 'hispeed.ch', 'sunrise.ch' ],
	],

	/* ── Belgium ───────────────────────────────────────────────── */
	'BE' => [
		'name'               => 'Belgium',
		'male_first_names'   => [ 'Noah', 'Lucas', 'Louis', 'Liam', 'Arthur', 'Adam', 'Jules', 'Victor', 'Nathan', 'Mohamed', 'Thomas', 'Milan', 'Alexander', 'Maxime', 'Mathis', 'Elias', 'Wout', 'Jasper', 'Senne', 'Emile' ],
		'female_first_names' => [ 'Emma', 'Louise', 'Olivia', 'Marie', 'Alice', 'Noor', 'Mila', 'Lotte', 'Elena', 'Charlotte', 'Julie', 'Laura', 'Fien', 'Lisa', 'Lien', 'Sarah', 'Hannah', 'Manon', 'Elise', 'Axelle' ],
		'last_names'         => [ 'Peeters', 'Janssens', 'Maes', 'Jacobs', 'Willems', 'Claes', 'Goossens', 'Wouters', 'De Smedt', 'Mertens', 'Hermans', 'Leclercq', 'Dupont', 'Lambert', 'Claeys', 'Stevens', 'Martens', 'Simon', 'Michiels', 'Leemans' ],
		'cities'             => [ 'Brussels', 'Antwerp', 'Ghent', 'Charleroi', 'Liege', 'Bruges', 'Namur', 'Leuven', 'Mons', 'Mechelen', 'Aalst', 'Hasselt', 'Kortrijk', 'Ostend', 'Tournai' ],
		'states'             => [],
		'street_names'       => [ 'Kerk', 'Stations', 'School', 'Nieuw', 'Kapel', 'Hoog', 'Dorps', 'Markt', 'Veld', 'Berg', 'Groen', 'Bos', 'Park', 'Linde', 'Eik' ],
		'street_suffixes'    => [ 'straat', 'laan', 'weg', 'plein', 'lei' ],
		'address_format'     => '{s}{t} {n}',
		'phone_formats'      => [ '+32 4## ## ## ##' ],
		'postcode_formats'   => [ '####' ],
		'email_domains'      => [ 'gmail.com', 'hotmail.be', 'outlook.be', 'skynet.be', 'telenet.be', 'proximus.be', 'yahoo.com' ],
	],

	/* ── Ireland ───────────────────────────────────────────────── */
	'IE' => [
		'name'               => 'Ireland',
		'male_first_names'   => [ 'Jack', 'James', 'Noah', 'Conor', 'Daniel', 'Liam', 'Sean', 'Fionn', 'Oisin', 'Cian', 'Luke', 'Patrick', 'Adam', 'Tadhg', 'Darragh', 'Ryan', 'Michael', 'Shane', 'Cathal', 'Eoin' ],
		'female_first_names' => [ 'Emily', 'Grace', 'Fiadh', 'Sophie', 'Ava', 'Amelia', 'Ella', 'Lily', 'Mia', 'Lucy', 'Aoife', 'Caoimhe', 'Saoirse', 'Ciara', 'Niamh', 'Roisin', 'Siobhan', 'Sinead', 'Maeve', 'Orla' ],
		'last_names'         => [ 'Murphy', 'Kelly', 'Sullivan', 'Walsh', 'Smith', 'Brien', 'Byrne', 'Ryan', 'Connor', 'Neill', 'Doyle', 'McCarthy', 'Gallagher', 'Doherty', 'Kenny', 'Murray', 'Brennan', 'Burke', 'Collins', 'Duffy' ],
		'cities'             => [ 'Dublin', 'Cork', 'Limerick', 'Galway', 'Waterford', 'Drogheda', 'Kilkenny', 'Wexford', 'Sligo', 'Athlone', 'Dundalk', 'Ennis', 'Tralee', 'Letterkenny', 'Naas' ],
		'states'             => [],
		'street_names'       => [ 'Main', 'Church', 'High', 'Market', 'Bridge', 'Castle', 'Patrick', 'Abbey', 'Thomas', 'Barrack', 'Shop', 'Quay', 'Strand', 'New', 'North' ],
		'street_suffixes'    => [ 'Street', 'Road', 'Avenue', 'Lane', 'Drive', 'Close', 'Park', 'Way', 'Crescent', 'Place' ],
		'address_format'     => '{n} {s} {t}',
		'phone_formats'      => [ '+353 ## ### ####' ],
		'postcode_formats'   => [ 'A## A#A#' ],
		'email_domains'      => [ 'gmail.com', 'yahoo.ie', 'outlook.ie', 'hotmail.com', 'eircom.net', 'icloud.com', 'live.ie' ],
	],

	/* ── India ─────────────────────────────────────────────────── */
	'IN' => [
		'name'               => 'India',
		'male_first_names'   => [ 'Aarav', 'Vivaan', 'Aditya', 'Vihaan', 'Arjun', 'Sai', 'Reyansh', 'Ayaan', 'Krishna', 'Ishaan', 'Rahul', 'Vikram', 'Amit', 'Rohan', 'Nikhil', 'Suresh', 'Rajesh', 'Karan', 'Ankit', 'Deepak' ],
		'female_first_names' => [ 'Saanvi', 'Aanya', 'Aadhya', 'Aaradhya', 'Ananya', 'Pari', 'Anika', 'Priya', 'Neha', 'Divya', 'Pooja', 'Anjali', 'Shruti', 'Riya', 'Kavya', 'Meera', 'Sunita', 'Nisha', 'Sonia', 'Deepika' ],
		'last_names'         => [ 'Sharma', 'Patel', 'Singh', 'Kumar', 'Gupta', 'Verma', 'Joshi', 'Shah', 'Reddy', 'Nair', 'Mehta', 'Rao', 'Mishra', 'Agarwal', 'Iyer', 'Bhat', 'Chauhan', 'Das', 'Pillai', 'Malhotra' ],
		'cities'             => [ 'Mumbai', 'Delhi', 'Bangalore', 'Hyderabad', 'Chennai', 'Kolkata', 'Pune', 'Ahmedabad', 'Jaipur', 'Lucknow', 'Surat', 'Chandigarh', 'Kochi', 'Indore', 'Nagpur' ],
		'states'             => [ 'MH', 'DL', 'KA', 'TN', 'UP', 'WB', 'GJ', 'RJ', 'KL', 'AP', 'TS', 'MP', 'HR', 'PB', 'GA' ],
		'street_names'       => [ 'MG', 'Gandhi', 'Nehru', 'Patel', 'Sardar', 'Ambedkar', 'Tagore', 'Station', 'Temple', 'Market', 'Lake', 'Park', 'Hill', 'Church', 'Link' ],
		'street_suffixes'    => [ 'Road', 'Street', 'Nagar', 'Lane', 'Marg', 'Path', 'Colony' ],
		'address_format'     => '{n}, {s} {t}',
		'phone_formats'      => [ '+91 #####-#####' ],
		'postcode_formats'   => [ '######' ],
		'email_domains'      => [ 'gmail.com', 'yahoo.co.in', 'outlook.com', 'hotmail.com', 'rediffmail.com', 'sify.com', 'icloud.com' ],
	],

	/* ── South Korea ───────────────────────────────────────────── */
	'KR' => [
		'name'               => 'South Korea',
		'male_first_names'   => [ 'Minjun', 'Seo-jun', 'Joon', 'Hyun', 'Jimin', 'Taeyang', 'Dohyun', 'Jihoon', 'Seojin', 'Woojin', 'Jungwoo', 'Sunghoon', 'Jaehyun', 'Donghyun', 'Sungmin', 'Taehyung', 'Jinwoo', 'Yoonho', 'Minho', 'Seungho' ],
		'female_first_names' => [ 'Seo-yeon', 'Jiwoo', 'Hayun', 'Chaewon', 'Jieun', 'Minji', 'Yuna', 'Subin', 'Yejin', 'Dahyun', 'Eunji', 'Soojin', 'Hana', 'Nayeon', 'Jiyeon', 'Soyeon', 'Hyejin', 'Areum', 'Yerin', 'Seoyun' ],
		'last_names'         => [ 'Kim', 'Lee', 'Park', 'Choi', 'Jung', 'Kang', 'Cho', 'Yoon', 'Jang', 'Lim', 'Han', 'Oh', 'Seo', 'Shin', 'Kwon', 'Hwang', 'Ahn', 'Song', 'Yoo', 'Hong' ],
		'cities'             => [ 'Seoul', 'Busan', 'Incheon', 'Daegu', 'Daejeon', 'Gwangju', 'Suwon', 'Ulsan', 'Changwon', 'Seongnam', 'Goyang', 'Yongin', 'Cheongju', 'Jeonju', 'Jeju' ],
		'states'             => [],
		'street_names'       => [ 'Gangnam', 'Teheran', 'Sejong', 'Jongno', 'Eulji', 'Samseong', 'Yeoksam', 'Apgujeong', 'Hannam', 'Itaewon', 'Bukchon', 'Insadong', 'Myeongdong', 'Hongdae', 'Sinchon' ],
		'street_suffixes'    => [ '-ro', '-daero', '-gil' ],
		'address_format'     => '{s}{t} {n}',
		'phone_formats'      => [ '+82 10-####-####' ],
		'postcode_formats'   => [ '#####' ],
		'email_domains'      => [ 'gmail.com', 'naver.com', 'daum.net', 'hanmail.net', 'kakao.com', 'outlook.com', 'yahoo.co.kr' ],
	],

	/* ── Norway ──────────────────────────────────────────────────── */
	'NO' => [
		'name'               => 'Norway',
		'male_first_names'   => [ 'Lars', 'Erik', 'Jan', 'Ole', 'Bjørn', 'Petter', 'Kristian', 'Magnus', 'Henrik', 'Eirik', 'Thomas', 'Andreas', 'Marius', 'Martin', 'Daniel', 'Stian', 'Håkon', 'Geir', 'Trond', 'Knut' ],
		'female_first_names' => [ 'Ingrid', 'Anne', 'Kari', 'Liv', 'Marit', 'Hilde', 'Astrid', 'Ragnhild', 'Solveig', 'Silje', 'Camilla', 'Maria', 'Kristin', 'Berit', 'Nina', 'Elin', 'Sigrid', 'Turid', 'Heidi', 'Mette' ],
		'last_names'         => [ 'Hansen', 'Johansen', 'Olsen', 'Larsen', 'Andersen', 'Pedersen', 'Nilsen', 'Kristiansen', 'Jensen', 'Karlsen', 'Johnsen', 'Pettersen', 'Eriksen', 'Berg', 'Haugen', 'Hagen', 'Johannessen', 'Andreassen', 'Jacobsen', 'Dahl' ],
		'cities'             => [ 'Oslo', 'Bergen', 'Trondheim', 'Stavanger', 'Drammen', 'Fredrikstad', 'Kristiansand', 'Tromsø', 'Sandnes', 'Sarpsborg', 'Ålesund', 'Sandefjord', 'Haugesund', 'Tønsberg', 'Bodø' ],
		'states'             => [],
		'street_names'       => [ 'Storgata', 'Kirkegata', 'Kongens gate', 'Dronningens gate', 'Torggata', 'Markveien', 'Grünerløkka', 'Bogstadveien', 'Majorstuen', 'Frognerveien' ],
		'street_suffixes'    => [ '' ],
		'address_format'     => '{s} {n}',
		'phone_formats'      => [ '+47 ### ## ###' ],
		'postcode_formats'   => [ '####' ],
		'email_domains'      => [ 'gmail.com', 'outlook.com', 'online.no', 'hotmail.com', 'yahoo.no' ],
	],

	/* ── Denmark ─────────────────────────────────────────────────── */
	'DK' => [
		'name'               => 'Denmark',
		'male_first_names'   => [ 'Lars', 'Jens', 'Peter', 'Henrik', 'Søren', 'Mads', 'Rasmus', 'Mikkel', 'Frederik', 'Christian', 'Anders', 'Thomas', 'Martin', 'Kasper', 'Jesper', 'Nikolaj', 'Emil', 'Jonas', 'Oliver', 'Simon' ],
		'female_first_names' => [ 'Anne', 'Kirsten', 'Mette', 'Helle', 'Lene', 'Camilla', 'Rikke', 'Louise', 'Sofie', 'Katrine', 'Ida', 'Maria', 'Line', 'Sara', 'Emma', 'Julie', 'Laura', 'Nanna', 'Maja', 'Freja' ],
		'last_names'         => [ 'Jensen', 'Nielsen', 'Hansen', 'Pedersen', 'Andersen', 'Christensen', 'Larsen', 'Sørensen', 'Rasmussen', 'Jørgensen', 'Petersen', 'Madsen', 'Kristensen', 'Olsen', 'Thomsen', 'Poulsen', 'Johansen', 'Knudsen', 'Mortensen', 'Møller' ],
		'cities'             => [ 'Copenhagen', 'Aarhus', 'Odense', 'Aalborg', 'Esbjerg', 'Randers', 'Kolding', 'Horsens', 'Vejle', 'Roskilde', 'Herning', 'Silkeborg', 'Næstved', 'Fredericia', 'Viborg' ],
		'states'             => [],
		'street_names'       => [ 'Vestergade', 'Nørregade', 'Østergade', 'Søndergade', 'Hovedgaden', 'Strandvejen', 'Parkvej', 'Skolevej', 'Kirkevej', 'Damvej' ],
		'street_suffixes'    => [ '' ],
		'address_format'     => '{s} {n}',
		'phone_formats'      => [ '+45 ## ## ## ##' ],
		'postcode_formats'   => [ '####' ],
		'email_domains'      => [ 'gmail.com', 'outlook.dk', 'hotmail.dk', 'jubii.dk', 'yahoo.dk' ],
	],

	/* ── Finland ─────────────────────────────────────────────────── */
	'FI' => [
		'name'               => 'Finland',
		'male_first_names'   => [ 'Juhani', 'Mikael', 'Matti', 'Juha', 'Antti', 'Timo', 'Pekka', 'Jari', 'Markku', 'Heikki', 'Lauri', 'Ville', 'Aleksi', 'Eero', 'Ilkka', 'Olli', 'Petri', 'Sami', 'Tuomas', 'Valtteri' ],
		'female_first_names' => [ 'Maria', 'Helena', 'Aino', 'Anneli', 'Päivi', 'Leena', 'Riitta', 'Sari', 'Johanna', 'Kaarina', 'Tiina', 'Minna', 'Hanna', 'Elina', 'Katja', 'Satu', 'Tuuli', 'Noora', 'Emilia', 'Iida' ],
		'last_names'         => [ 'Korhonen', 'Virtanen', 'Mäkinen', 'Nieminen', 'Mäkelä', 'Hämäläinen', 'Laine', 'Heikkinen', 'Koskinen', 'Järvinen', 'Lehtonen', 'Lehtinen', 'Saarinen', 'Salminen', 'Heinonen', 'Niemi', 'Heikkilä', 'Kinnunen', 'Salonen', 'Turunen' ],
		'cities'             => [ 'Helsinki', 'Espoo', 'Tampere', 'Vantaa', 'Oulu', 'Turku', 'Jyväskylä', 'Lahti', 'Kuopio', 'Pori', 'Kouvola', 'Joensuu', 'Lappeenranta', 'Hämeenlinna', 'Vaasa' ],
		'states'             => [],
		'street_names'       => [ 'Mannerheimintie', 'Aleksanterinkatu', 'Hämeenkatu', 'Kauppakatu', 'Torikatu', 'Kirkkokatu', 'Puistokatu', 'Ratakatu', 'Satamakatu', 'Linnankatu' ],
		'street_suffixes'    => [ '' ],
		'address_format'     => '{s} {n}',
		'phone_formats'      => [ '+358 40 ### ####', '+358 50 ### ####' ],
		'postcode_formats'   => [ '#####' ],
		'email_domains'      => [ 'gmail.com', 'outlook.com', 'hotmail.com', 'elisanet.fi', 'kolumbus.fi', 'yahoo.com' ],
	],

	/* ── Greece ──────────────────────────────────────────────────── */
	'GR' => [
		'name'               => 'Greece',
		'male_first_names'   => [ 'Georgios', 'Ioannis', 'Konstantinos', 'Dimitrios', 'Nikolaos', 'Panagiotis', 'Christos', 'Athanasios', 'Vasileios', 'Michail', 'Alexandros', 'Evangelos', 'Theodoros', 'Andreas', 'Spyridon', 'Petros', 'Antonios', 'Sotirios', 'Kostas', 'Ilias' ],
		'female_first_names' => [ 'Maria', 'Eleni', 'Aikaterini', 'Vasiliki', 'Sofia', 'Angeliki', 'Georgia', 'Dimitra', 'Ioanna', 'Konstantina', 'Paraskevi', 'Anastasia', 'Chrysoula', 'Athina', 'Kalliopi', 'Fotini', 'Panagiota', 'Nikoleta', 'Stamatia', 'Olga' ],
		'last_names'         => [ 'Papadopoulos', 'Vlachos', 'Angelopoulos', 'Nikolaidis', 'Papadakis', 'Georgiou', 'Christodoulou', 'Oikonomou', 'Karagiannis', 'Pappas', 'Ioannou', 'Alexiou', 'Athanasiou', 'Konstantinou', 'Dimitriou', 'Vasileiou', 'Theodorou', 'Makris', 'Stavrou', 'Michailidis' ],
		'cities'             => [ 'Athens', 'Thessaloniki', 'Patras', 'Heraklion', 'Larissa', 'Volos', 'Ioannina', 'Kavala', 'Chania', 'Rhodes', 'Kalamata', 'Corfu', 'Alexandroupoli', 'Serres', 'Trikala' ],
		'states'             => [],
		'street_names'       => [ 'Ermou', 'Stadiou', 'Panepistimiou', 'Vassilissis Sofias', 'Akadimias', 'Patision', 'Solonos', 'Tsimiski', 'Egnatia', 'Mitropoleos' ],
		'street_suffixes'    => [ '' ],
		'address_format'     => '{s} {n}',
		'phone_formats'      => [ '+30 69## ### ###' ],
		'postcode_formats'   => [ '### ##' ],
		'email_domains'      => [ 'gmail.com', 'hotmail.com', 'yahoo.gr', 'outlook.com', 'otenet.gr' ],
	],

	/* ── Hungary ─────────────────────────────────────────────────── */
	'HU' => [
		'name'               => 'Hungary',
		'male_first_names'   => [ 'László', 'István', 'József', 'János', 'Zoltán', 'Sándor', 'Gábor', 'Ferenc', 'Attila', 'Péter', 'Tamás', 'Zsolt', 'Tibor', 'András', 'Imre', 'Csaba', 'Balázs', 'Gyula', 'Dávid', 'Bence' ],
		'female_first_names' => [ 'Mária', 'Erzsébet', 'Katalin', 'Ilona', 'Éva', 'Anna', 'Zsuzsanna', 'Margit', 'Judit', 'Ágnes', 'Krisztina', 'Andrea', 'Eszter', 'Mónika', 'Anikó', 'Viktória', 'Laura', 'Dóra', 'Réka', 'Boglárka' ],
		'last_names'         => [ 'Nagy', 'Kovács', 'Tóth', 'Szabó', 'Horváth', 'Varga', 'Kiss', 'Molnár', 'Németh', 'Farkas', 'Balogh', 'Papp', 'Takács', 'Juhász', 'Lakatos', 'Mészáros', 'Oláh', 'Simon', 'Rácz', 'Fekete' ],
		'cities'             => [ 'Budapest', 'Debrecen', 'Szeged', 'Miskolc', 'Pécs', 'Győr', 'Nyíregyháza', 'Kecskemét', 'Székesfehérvár', 'Szombathely', 'Szolnok', 'Eger', 'Tatabánya', 'Kaposvár', 'Sopron' ],
		'states'             => [],
		'street_names'       => [ 'Kossuth', 'Petőfi', 'Ady Endre', 'Rákóczi', 'Széchenyi', 'Deák Ferenc', 'Bajcsy-Zsilinszky', 'Bartók Béla', 'Andrássy', 'Váci' ],
		'street_suffixes'    => [ ' utca', ' út', ' tér' ],
		'address_format'     => '{s}{t} {n}',
		'phone_formats'      => [ '+36 20 ### ####', '+36 30 ### ####', '+36 70 ### ####' ],
		'postcode_formats'   => [ '####' ],
		'email_domains'      => [ 'gmail.com', 'freemail.hu', 'citromail.hu', 'hotmail.com', 'yahoo.com', 'outlook.com' ],
	],

	/* ── Slovakia ────────────────────────────────────────────────── */
	'SK' => [
		'name'               => 'Slovakia',
		'male_first_names'   => [ 'Jozef', 'Ján', 'Peter', 'Martin', 'Milan', 'Miroslav', 'Tomáš', 'Michal', 'Marek', 'Pavol', 'Štefan', 'Dušan', 'Vladimír', 'Ladislav', 'Juraj', 'Roman', 'Samuel', 'Jakub', 'Matej', 'Lukáš' ],
		'female_first_names' => [ 'Mária', 'Jana', 'Eva', 'Anna', 'Zuzana', 'Katarína', 'Martina', 'Monika', 'Alena', 'Helena', 'Daniela', 'Veronika', 'Lenka', 'Silvia', 'Petra', 'Andrea', 'Iveta', 'Barbora', 'Simona', 'Lucia' ],
		'last_names'         => [ 'Horváth', 'Kováč', 'Varga', 'Tóth', 'Nagy', 'Baláž', 'Molnár', 'Szabó', 'Kučera', 'Novák', 'Černý', 'Polák', 'Šimko', 'Lukáč', 'Oravec', 'Jurčo', 'Blaho', 'Valent', 'Hudák', 'Kováčik' ],
		'cities'             => [ 'Bratislava', 'Košice', 'Prešov', 'Žilina', 'Nitra', 'Banská Bystrica', 'Trnava', 'Martin', 'Trenčín', 'Poprad', 'Piešťany', 'Zvolen', 'Komárno', 'Levice', 'Michalovce' ],
		'states'             => [],
		'street_names'       => [ 'Hlavná', 'Štúrova', 'Obchodná', 'Dunajská', 'Hviezdoslavovo námestie', 'Štefánikova', 'Kollárova', 'Mlynská', 'Puškinova', 'Francisciho' ],
		'street_suffixes'    => [ '' ],
		'address_format'     => '{s} {n}',
		'phone_formats'      => [ '+421 9## ### ###' ],
		'postcode_formats'   => [ '### ##' ],
		'email_domains'      => [ 'gmail.com', 'azet.sk', 'centrum.sk', 'hotmail.com', 'outlook.com', 'yahoo.com' ],
	],

	/* ── Croatia ─────────────────────────────────────────────────── */
	'HR' => [
		'name'               => 'Croatia',
		'male_first_names'   => [ 'Ivan', 'Marko', 'Josip', 'Tomislav', 'Ante', 'Stjepan', 'Davor', 'Darko', 'Hrvoje', 'Goran', 'Branimir', 'Matej', 'Luka', 'Filip', 'Petar', 'Nikola', 'Marin', 'Boris', 'Krešimir', 'Dragan' ],
		'female_first_names' => [ 'Ana', 'Marija', 'Ivana', 'Marina', 'Maja', 'Jelena', 'Katarina', 'Mirjana', 'Andrea', 'Vesna', 'Gordana', 'Petra', 'Dragana', 'Lucija', 'Sara', 'Nina', 'Tina', 'Monika', 'Sandra', 'Tajana' ],
		'last_names'         => [ 'Horvat', 'Kovačević', 'Babić', 'Marić', 'Jurić', 'Novak', 'Knežević', 'Vuković', 'Matić', 'Tomić', 'Pavlović', 'Kovačić', 'Perić', 'Blažević', 'Grgić', 'Radić', 'Petrović', 'Vidović', 'Bošnjak', 'Filipović' ],
		'cities'             => [ 'Zagreb', 'Split', 'Rijeka', 'Osijek', 'Zadar', 'Dubrovnik', 'Pula', 'Slavonski Brod', 'Karlovac', 'Varaždin', 'Šibenik', 'Sisak', 'Vinkovci', 'Bjelovar', 'Koprivnica' ],
		'states'             => [],
		'street_names'       => [ 'Ilica', 'Vukovarska', 'Savska', 'Dubrovačka', 'Zagrebačka', 'Splitska', 'Gajeva', 'Radićeva', 'Praška', 'Jurišićeva' ],
		'street_suffixes'    => [ '' ],
		'address_format'     => '{s} {n}',
		'phone_formats'      => [ '+385 9# ### ####' ],
		'postcode_formats'   => [ '#####' ],
		'email_domains'      => [ 'gmail.com', 'hotmail.com', 'yahoo.com', 'net.hr', 'outlook.com' ],
	],

	/* ── Bulgaria ────────────────────────────────────────────────── */
	'BG' => [
		'name'               => 'Bulgaria',
		'male_first_names'   => [ 'Georgi', 'Ivan', 'Dimitar', 'Nikolay', 'Petar', 'Todor', 'Stefan', 'Hristo', 'Yordan', 'Aleksandar', 'Martin', 'Krasimir', 'Plamen', 'Emil', 'Bozhidar', 'Valentin', 'Atanas', 'Daniel', 'Viktor', 'Lyubomir' ],
		'female_first_names' => [ 'Maria', 'Ivanka', 'Elena', 'Desislava', 'Daniela', 'Petya', 'Silvia', 'Teodora', 'Gergana', 'Valentina', 'Galina', 'Tsvetelina', 'Kalina', 'Viktoriya', 'Radostina', 'Yordanka', 'Emiliya', 'Veselina', 'Boryana', 'Nadezhda' ],
		'last_names'         => [ 'Ivanov', 'Georgiev', 'Dimitrov', 'Petrov', 'Nikolov', 'Hristov', 'Todorov', 'Stoyanov', 'Angelov', 'Kolev', 'Atanasov', 'Vasilev', 'Yordanov', 'Stefanov', 'Markov', 'Marinov', 'Popov', 'Iliev', 'Enchev', 'Radev' ],
		'cities'             => [ 'Sofia', 'Plovdiv', 'Varna', 'Burgas', 'Ruse', 'Stara Zagora', 'Pleven', 'Sliven', 'Dobrich', 'Shumen', 'Blagoevgrad', 'Pernik', 'Haskovo', 'Yambol', 'Pazardzhik' ],
		'states'             => [],
		'street_names'       => [ 'Vitosha', 'Tsar Osvoboditel', 'Graf Ignatiev', 'Rakovski', 'Pirotska', 'Maria Luiza', 'Dondukov', 'Vasil Levski', 'Patriarh Evtimiy', 'Slivnitsa' ],
		'street_suffixes'    => [ '' ],
		'address_format'     => '{s} {n}',
		'phone_formats'      => [ '+359 8## ### ###' ],
		'postcode_formats'   => [ '####' ],
		'email_domains'      => [ 'gmail.com', 'abv.bg', 'mail.bg', 'hotmail.com', 'yahoo.com', 'outlook.com' ],
	],

	/* ── Lithuania ───────────────────────────────────────────────── */
	'LT' => [
		'name'               => 'Lithuania',
		'male_first_names'   => [ 'Jonas', 'Mantas', 'Tomas', 'Darius', 'Andrius', 'Marius', 'Mindaugas', 'Vytautas', 'Rokas', 'Lukas', 'Paulius', 'Gediminas', 'Donatas', 'Arnas', 'Edgaras', 'Karolis', 'Ignas', 'Justas', 'Dovydas', 'Aurimas' ],
		'female_first_names' => [ 'Jurgita', 'Rasa', 'Asta', 'Eglė', 'Rūta', 'Indrė', 'Gintarė', 'Inga', 'Kristina', 'Lina', 'Aistė', 'Vilma', 'Simona', 'Karolina', 'Ramunė', 'Dovilė', 'Vaida', 'Justina', 'Modesta', 'Gabija' ],
		'last_names'         => [ 'Kazlauskas', 'Jonaitis', 'Petrauskas', 'Jankauskas', 'Stankevičius', 'Paulauskas', 'Žukauskas', 'Butkus', 'Urbonas', 'Kavaliauskas', 'Vasiliauskas', 'Mačiulis', 'Šimkus', 'Balčiūnas', 'Pocius', 'Sakalauskas', 'Rimkus', 'Grigas', 'Morkvėnas', 'Zakarauskas' ],
		'cities'             => [ 'Vilnius', 'Kaunas', 'Klaipėda', 'Šiauliai', 'Panevėžys', 'Alytus', 'Marijampolė', 'Mažeikiai', 'Jonava', 'Utena', 'Kėdainiai', 'Telšiai', 'Tauragė', 'Ukmergė', 'Visaginas' ],
		'states'             => [],
		'street_names'       => [ 'Gedimino', 'Vilniaus', 'Laisvės', 'Savanorių', 'Konstitucijos', 'Pilies', 'Didžioji', 'Jogailos', 'Vokiečių', 'Pylimo' ],
		'street_suffixes'    => [ ' g.', ' pr.' ],
		'address_format'     => '{s}{t} {n}',
		'phone_formats'      => [ '+370 6## #####' ],
		'postcode_formats'   => [ 'LT-#####' ],
		'email_domains'      => [ 'gmail.com', 'inbox.lt', 'one.lt', 'hotmail.com', 'yahoo.com' ],
	],

	/* ── Latvia ──────────────────────────────────────────────────── */
	'LV' => [
		'name'               => 'Latvia',
		'male_first_names'   => [ 'Jānis', 'Andris', 'Juris', 'Māris', 'Aigars', 'Kārlis', 'Edgars', 'Mārtiņš', 'Rihards', 'Artūrs', 'Ivars', 'Gatis', 'Viktors', 'Aivars', 'Normunds', 'Dāvis', 'Uldis', 'Reinis', 'Krišjānis', 'Matīss' ],
		'female_first_names' => [ 'Ieva', 'Anna', 'Kristīne', 'Inese', 'Liene', 'Ilze', 'Dace', 'Sandra', 'Anita', 'Lāsma', 'Aija', 'Zane', 'Inga', 'Elīna', 'Laura', 'Madara', 'Baiba', 'Līga', 'Agnese', 'Marta' ],
		'last_names'         => [ 'Bērziņš', 'Kalniņš', 'Ozoliņš', 'Jansons', 'Liepiņš', 'Krūmiņš', 'Balodis', 'Eglītis', 'Zariņš', 'Kļaviņš', 'Vītoliņš', 'Celmiņš', 'Sproģis', 'Lācis', 'Grīnbergs', 'Vanags', 'Avotiņš', 'Rudzītis', 'Dravnieks', 'Pētersons' ],
		'cities'             => [ 'Riga', 'Daugavpils', 'Liepāja', 'Jelgava', 'Jūrmala', 'Ventspils', 'Rēzekne', 'Valmiera', 'Jēkabpils', 'Ogre', 'Tukums', 'Cēsis', 'Salaspils', 'Kuldīga', 'Olaine' ],
		'states'             => [],
		'street_names'       => [ 'Brīvības', 'Rīgas', 'Liepājas', 'Dārza', 'Skolas', 'Raiņa', 'Baznīcas', 'Stacijas', 'Parka', 'Tērbatas' ],
		'street_suffixes'    => [ ' iela', ' bulvāris' ],
		'address_format'     => '{s}{t} {n}',
		'phone_formats'      => [ '+371 2### ####' ],
		'postcode_formats'   => [ 'LV-####' ],
		'email_domains'      => [ 'gmail.com', 'inbox.lv', 'one.lv', 'hotmail.com', 'outlook.com' ],
	],

	/* ── Estonia ─────────────────────────────────────────────────── */
	'EE' => [
		'name'               => 'Estonia',
		'male_first_names'   => [ 'Andres', 'Jaan', 'Mati', 'Toomas', 'Peeter', 'Raivo', 'Mart', 'Aivar', 'Priit', 'Tarmo', 'Jaanus', 'Meelis', 'Rain', 'Kaspar', 'Martin', 'Oliver', 'Markus', 'Rasmus', 'Sander', 'Kevin' ],
		'female_first_names' => [ 'Tiina', 'Katrin', 'Sirje', 'Anne', 'Maie', 'Kadri', 'Piret', 'Merle', 'Kersti', 'Liina', 'Maria', 'Laura', 'Karin', 'Maris', 'Triin', 'Kristiina', 'Liis', 'Heli', 'Anneli', 'Getter' ],
		'last_names'         => [ 'Tamm', 'Saar', 'Sepp', 'Mägi', 'Kask', 'Kukk', 'Rebane', 'Ilves', 'Pärn', 'Kuusk', 'Lepik', 'Raudsepp', 'Kangur', 'Lõhmus', 'Org', 'Mitt', 'Koppel', 'Põder', 'Vaher', 'Jõgi' ],
		'cities'             => [ 'Tallinn', 'Tartu', 'Narva', 'Pärnu', 'Kohtla-Järve', 'Viljandi', 'Rakvere', 'Maardu', 'Sillamäe', 'Kuressaare', 'Valga', 'Võru', 'Haapsalu', 'Jõhvi', 'Paide' ],
		'states'             => [],
		'street_names'       => [ 'Viru', 'Narva mnt', 'Pärnu mnt', 'Liivalaia', 'Gonsiori', 'Tartu mnt', 'Endla', 'Paldiski mnt', 'Sõpruse pst', 'Mustamäe tee' ],
		'street_suffixes'    => [ '' ],
		'address_format'     => '{s} {n}',
		'phone_formats'      => [ '+372 5### ####' ],
		'postcode_formats'   => [ '#####' ],
		'email_domains'      => [ 'gmail.com', 'hot.ee', 'mail.ee', 'outlook.com', 'yahoo.com' ],
	],

	/* ── Singapore ───────────────────────────────────────────────── */
	'SG' => [
		'name'               => 'Singapore',
		'male_first_names'   => [ 'Wei', 'Jun', 'Ming', 'Jia', 'Yi', 'Zhi', 'Kai', 'Ray', 'Ryan', 'Marcus', 'Aaron', 'Darren', 'Kevin', 'Nicholas', 'Daniel', 'Justin', 'Kenneth', 'Bryan', 'Jeremy', 'Adrian' ],
		'female_first_names' => [ 'Hui', 'Xin', 'Ling', 'Ying', 'Jia', 'Grace', 'Sarah', 'Rachel', 'Amanda', 'Michelle', 'Nicole', 'Chloe', 'Vanessa', 'Natalie', 'Alicia', 'Samantha', 'Joanne', 'Cheryl', 'Jasmine', 'Melissa' ],
		'last_names'         => [ 'Tan', 'Lim', 'Lee', 'Ng', 'Wong', 'Goh', 'Chua', 'Chan', 'Ong', 'Teo', 'Koh', 'Low', 'Yeo', 'Tay', 'Ho', 'Sim', 'Chong', 'Wee', 'Foo', 'Soh' ],
		'cities'             => [ 'Singapore' ],
		'states'             => [],
		'street_names'       => [ 'Orchard Road', 'Marina Boulevard', 'Raffles Place', 'Shenton Way', 'Cecil Street', 'Robinson Road', 'Telok Ayer Street', 'Tanjong Pagar Road', 'Bukit Timah Road', 'Duxton Road' ],
		'street_suffixes'    => [ '' ],
		'address_format'     => '{s} {n}',
		'phone_formats'      => [ '+65 8### ####', '+65 9### ####' ],
		'postcode_formats'   => [ '######' ],
		'email_domains'      => [ 'gmail.com', 'hotmail.com', 'yahoo.com.sg', 'outlook.sg', 'live.com' ],
	],

	/* ── New Zealand ─────────────────────────────────────────────── */
	'NZ' => [
		'name'               => 'New Zealand',
		'male_first_names'   => [ 'James', 'John', 'David', 'Michael', 'Daniel', 'Matthew', 'Thomas', 'Joshua', 'William', 'Samuel', 'Oliver', 'Jack', 'Liam', 'Noah', 'Benjamin', 'Lucas', 'Ethan', 'Mason', 'Logan', 'Jacob' ],
		'female_first_names' => [ 'Sarah', 'Emma', 'Jessica', 'Charlotte', 'Olivia', 'Sophie', 'Grace', 'Emily', 'Hannah', 'Amelia', 'Isla', 'Mia', 'Ruby', 'Lily', 'Isabella', 'Ella', 'Ava', 'Harper', 'Zoe', 'Chloe' ],
		'last_names'         => [ 'Smith', 'Williams', 'Brown', 'Wilson', 'Taylor', 'Thomas', 'Anderson', 'Harris', 'Jones', 'Robinson', 'Walker', 'Hall', 'Martin', 'Campbell', 'Thompson', 'King', 'Scott', 'Mitchell', 'White', 'Clark' ],
		'cities'             => [ 'Auckland', 'Wellington', 'Christchurch', 'Hamilton', 'Tauranga', 'Dunedin', 'Lower Hutt', 'Palmerston North', 'Napier', 'Nelson', 'Rotorua', 'New Plymouth', 'Whangarei', 'Invercargill', 'Queenstown' ],
		'states'             => [],
		'street_names'       => [ 'Queen', 'King', 'Victoria', 'High', 'George', 'Lambton', 'Cuba', 'Courtney', 'Willis', 'Taranaki', 'Colombo', 'Cashel', 'Hereford', 'Lichfield', 'Riccarton' ],
		'street_suffixes'    => [ ' Street', ' Road', ' Avenue', ' Place', ' Drive' ],
		'address_format'     => '{n} {s}{t}',
		'phone_formats'      => [ '+64 21 ### ####', '+64 22 ### ####', '+64 27 ### ####' ],
		'postcode_formats'   => [ '####' ],
		'email_domains'      => [ 'gmail.com', 'outlook.co.nz', 'xtra.co.nz', 'yahoo.co.nz', 'hotmail.com' ],
	],

	/* ── Argentina ───────────────────────────────────────────────── */
	'AR' => [
		'name'               => 'Argentina',
		'male_first_names'   => [ 'Juan', 'Carlos', 'Luis', 'Jorge', 'Miguel', 'Diego', 'Pablo', 'Martín', 'Alejandro', 'Nicolás', 'Federico', 'Marcelo', 'Sergio', 'Fernando', 'Daniel', 'Sebastián', 'Matías', 'Lucas', 'Tomás', 'Facundo' ],
		'female_first_names' => [ 'María', 'Ana', 'Laura', 'Carolina', 'Luciana', 'Florencia', 'Valentina', 'Camila', 'Romina', 'Agustina', 'Sofía', 'Victoria', 'Paula', 'Julieta', 'Milagros', 'Daniela', 'Natalia', 'Mercedes', 'Celeste', 'Belén' ],
		'last_names'         => [ 'González', 'Rodríguez', 'Gómez', 'Fernández', 'López', 'Díaz', 'Martínez', 'Pérez', 'García', 'Sánchez', 'Romero', 'Suárez', 'Torres', 'Álvarez', 'Ruiz', 'Gutiérrez', 'Acosta', 'Medina', 'Pereyra', 'Herrera' ],
		'cities'             => [ 'Buenos Aires', 'Córdoba', 'Rosario', 'Mendoza', 'La Plata', 'Tucumán', 'Mar del Plata', 'Salta', 'Santa Fe', 'San Juan', 'Resistencia', 'Neuquén', 'Corrientes', 'Bahía Blanca', 'Posadas' ],
		'states'             => [ 'Buenos Aires', 'Córdoba', 'Santa Fe', 'Mendoza', 'Tucumán', 'Entre Ríos', 'Salta', 'Misiones', 'Corrientes', 'Chaco' ],
		'street_names'       => [ 'San Martín', 'Belgrano', 'Rivadavia', 'Mitre', 'Sarmiento', 'Alem', 'Corrientes', 'Santa Fe', 'Córdoba', 'Libertad' ],
		'street_suffixes'    => [ '' ],
		'address_format'     => '{s} {n}',
		'phone_formats'      => [ '+54 9 11 ####-####' ],
		'postcode_formats'   => [ '####' ],
		'email_domains'      => [ 'gmail.com', 'hotmail.com', 'yahoo.com.ar', 'outlook.com', 'live.com.ar' ],
	],

	/* ── Colombia ────────────────────────────────────────────────── */
	'CO' => [
		'name'               => 'Colombia',
		'male_first_names'   => [ 'Santiago', 'Andrés', 'Juan', 'Carlos', 'David', 'Daniel', 'Sebastián', 'Alejandro', 'Felipe', 'Nicolás', 'Camilo', 'Jorge', 'Miguel', 'Diego', 'Luis', 'Javier', 'Mateo', 'Ricardo', 'Óscar', 'Manuel' ],
		'female_first_names' => [ 'María', 'Laura', 'Valentina', 'Camila', 'Daniela', 'Sofía', 'Natalia', 'Andrea', 'Carolina', 'Marcela', 'Diana', 'Paula', 'Luisa', 'Juliana', 'Gabriela', 'Alejandra', 'Mariana', 'Sara', 'Isabella', 'Ángela' ],
		'last_names'         => [ 'García', 'Rodríguez', 'Martínez', 'López', 'González', 'Hernández', 'Díaz', 'Sánchez', 'Ramírez', 'Torres', 'Vargas', 'Morales', 'Rojas', 'Restrepo', 'Castro', 'Jiménez', 'Ospina', 'Giraldo', 'Gutiérrez', 'Ríos' ],
		'cities'             => [ 'Bogotá', 'Medellín', 'Cali', 'Barranquilla', 'Cartagena', 'Bucaramanga', 'Pereira', 'Santa Marta', 'Manizales', 'Ibagué', 'Cúcuta', 'Villavicencio', 'Pasto', 'Neiva', 'Armenia' ],
		'states'             => [ 'Cundinamarca', 'Antioquia', 'Valle del Cauca', 'Atlántico', 'Bolívar', 'Santander', 'Risaralda', 'Magdalena', 'Caldas', 'Tolima' ],
		'street_names'       => [ 'Carrera', 'Calle', 'Avenida', 'Transversal', 'Diagonal' ],
		'street_suffixes'    => [ '' ],
		'address_format'     => '{s} {n}',
		'phone_formats'      => [ '+57 3## ### ####' ],
		'postcode_formats'   => [ '######' ],
		'email_domains'      => [ 'gmail.com', 'hotmail.com', 'yahoo.com', 'outlook.com', 'live.com' ],
	],

	/* ── Israel ──────────────────────────────────────────────────── */
	'IL' => [
		'name'               => 'Israel',
		'male_first_names'   => [ 'David', 'Yosef', 'Moshe', 'Daniel', 'Noam', 'Eitan', 'Itay', 'Omer', 'Amit', 'Alon', 'Ariel', 'Lior', 'Ori', 'Gal', 'Tomer', 'Nir', 'Ido', 'Yonatan', 'Rotem', 'Elad' ],
		'female_first_names' => [ 'Noa', 'Tamar', 'Shira', 'Yael', 'Maya', 'Michal', 'Liora', 'Roni', 'Dana', 'Hila', 'Keren', 'Tal', 'Chen', 'Inbal', 'Efrat', 'Mor', 'Sapir', 'Gali', 'Noga', 'Adi' ],
		'last_names'         => [ 'Cohen', 'Levi', 'Mizrahi', 'Peretz', 'Biton', 'Dahan', 'Avraham', 'Friedman', 'Shapira', 'Katz', 'Azulay', 'Malka', 'Yosef', 'Alon', 'Bar', 'Goldman', 'Haim', 'Segal', 'Stern', 'Weiss' ],
		'cities'             => [ 'Tel Aviv', 'Jerusalem', 'Haifa', 'Rishon LeZion', 'Petah Tikva', 'Ashdod', 'Netanya', 'Beer Sheva', 'Holon', 'Bnei Brak', 'Ramat Gan', 'Rehovot', 'Ashkelon', 'Herzliya', 'Kfar Saba' ],
		'states'             => [],
		'street_names'       => [ 'Rothschild', 'Dizengoff', 'Allenby', 'Ben Yehuda', 'Herzl', 'Jabotinsky', 'Weizmann', 'Ben Gurion', 'Kaplan', 'HaYarkon' ],
		'street_suffixes'    => [ '' ],
		'address_format'     => '{s} {n}',
		'phone_formats'      => [ '+972 5#-###-####' ],
		'postcode_formats'   => [ '#######' ],
		'email_domains'      => [ 'gmail.com', 'walla.co.il', 'yahoo.com', 'hotmail.com', 'outlook.co.il' ],
	],

	/* ── South Africa ────────────────────────────────────────────── */
	'ZA' => [
		'name'               => 'South Africa',
		'male_first_names'   => [ 'Sipho', 'Thabo', 'David', 'John', 'James', 'Pieter', 'Willem', 'Johan', 'Bongani', 'Andile', 'Mandla', 'Lebo', 'Themba', 'Michael', 'Richard', 'Andreas', 'Francois', 'Heinrich', 'Daniel', 'Mark' ],
		'female_first_names' => [ 'Nomsa', 'Thandiwe', 'Sarah', 'Mary', 'Jennifer', 'Annemarie', 'Elsa', 'Lerato', 'Naledi', 'Zanele', 'Lindiwe', 'Ntombi', 'Michelle', 'Nicole', 'Jessica', 'Mariam', 'Fatima', 'Ingrid', 'Lisa', 'Amanda' ],
		'last_names'         => [ 'Nkosi', 'Dlamini', 'Ndlovu', 'Zulu', 'Khumalo', 'Van der Merwe', 'Botha', 'Pretorius', 'Naidoo', 'Pillay', 'Moyo', 'Smith', 'Williams', 'Jacobs', 'Mkhize', 'Mthembu', 'Louw', 'Venter', 'Du Plessis', 'Coetzee' ],
		'cities'             => [ 'Johannesburg', 'Cape Town', 'Durban', 'Pretoria', 'Port Elizabeth', 'Bloemfontein', 'East London', 'Polokwane', 'Nelspruit', 'Kimberley', 'Pietermaritzburg', 'Rustenburg', 'George', 'Stellenbosch', 'Sandton' ],
		'states'             => [ 'Gauteng', 'Western Cape', 'KwaZulu-Natal', 'Eastern Cape', 'Free State', 'Limpopo', 'Mpumalanga', 'North West', 'Northern Cape' ],
		'street_names'       => [ 'Long', 'Church', 'Main', 'Loop', 'Bree', 'Kloof', 'Strand', 'Adderley', 'Commissioner', 'Market' ],
		'street_suffixes'    => [ ' Street', ' Road', ' Avenue', ' Drive', ' Lane' ],
		'address_format'     => '{n} {s}{t}',
		'phone_formats'      => [ '+27 ## ### ####' ],
		'postcode_formats'   => [ '####' ],
		'email_domains'      => [ 'gmail.com', 'outlook.com', 'yahoo.com', 'webmail.co.za', 'mweb.co.za' ],
	],

];

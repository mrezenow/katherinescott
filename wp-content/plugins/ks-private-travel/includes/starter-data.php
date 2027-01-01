<?php
/**
 * Draft content and photography for the first build.
 *
 * Every photo is from Unsplash under the Unsplash License (free for commercial use,
 * attribution appreciated but not required). Destinations, experiences, postcards and
 * testimonials are genuine copy, except Expedition Cruise, Ski and Wellness, which are
 * drafts for Katherine to check.
 *
 * Photo tuple: [ Unsplash file id, Unsplash page slug, photographer, alt text, optional
 * crop as 'x,y,width,height' in pixels of the original ].
 *
 * @package ks-private-travel
 */

defined( 'ABSPATH' ) || exit;

return array(
	'pages'        => array(
		'home'         => array( 'Home', 'katherine-scott/home', '', 'Thoughtfully planned luxury holidays, shaped entirely around you, from a travel specialist with thirty years in the industry.', array( 'photo-1612698093158-e07ac200d44e', 'colorful-buildings-on-amalfi-cliffside-1zkHXas1GIo', 'Tom Podmore', 'Colourful houses on the Amalfi cliffside above the sea' ) ),
		'about-me'     => array( 'About Me', 'katherine-scott/about-page', 'page-hero', 'Thirty years in luxury travel, and the reason I now plan every journey personally.', array( 'photo-1596142332133-327e2a0ff006', 'vineyard-rows-on-tuscan-hillside-pnigODapPek', 'Johny Goerend', 'Vineyard rows on a Tuscan hillside' ) ),
		'experiences'  => array( 'Experiences', 'katherine-scott/experiences-page', 'page-hero', 'Honeymoons, family safaris, private yachts and grand rail journeys, each designed around how you want to feel.', array( 'photo-1627933577672-d191b77baa9c', 'hot-air-balloons-flying-over-the-mountains-during-daytime-7FyzRTZYufY', 'Niketh Vellanki', 'Hot air balloons over the rock valleys of Cappadocia, Turkey, in early light' ) ),
		'destinations' => array( 'Destinations', 'katherine-scott/destinations-page', 'page-hero', 'From Europe’s most enchanting destinations to the world’s most extraordinary hidden corners. These are the places I know best, and every journey is thoughtfully crafted around you.', array( 'photo-1488628278511-2177a435414d', 'compass-with-map-on-table-KpBXAOs80YI', 'Chris Lawton', 'Open atlas, camera and brass compass on a wooden table' ) ),
		'postcards'    => array( 'Postcards', '', '', 'Journeys I have taken, hotels I have stayed in and the small details that make a holiday unforgettable.', null ),
		'contact'      => array( 'Contact', 'katherine-scott/contact-page', 'page-hero', 'Start planning your next holiday with Katherine Scott. Share a few details and I will be in touch personally.', array( 'photo-1582719508461-905c673771fd', 'brown-wooden-lounge-chairs-on-brown-wooden-dock-during-daytime-xEaAoizNFV8', 'Sasha Kaunas', 'Wooden loungers on a dock above clear water' ) ),
	),

	// Destinations: [ title, excerpt, photo, body file in includes/content/ ]. Katherine's own words.
	'destinations' => array(
		array( 'Europe', 'A world of variety, right on our doorstep.', array( 'photo-1664433451451-11337deef597', 'a-small-island-with-villa-del-balbianello-on-it-32oHXq6phvA', 'Stanislav Gulei', 'Villa del Balbianello on its promontory on Lake Como' ), 'destination-europe' ),
		array( 'India & the Indian Ocean', 'Colours, calm and picture postcard islands.', array( 'photo-1590523277543-a94d2e4eb00b', 'brown-wooden-cottage-on-blue-body-of-water-during-daytime-k9Zeq6EH_bk', 'Mike Swigunski', 'Overwater villa above a turquoise Maldives lagoon' ), 'destination-india-indian-ocean' ),
		array( 'Africa', 'One continent, a thousand different journeys.', array( 'photo-1707410436272-1bcc71ecafb3', 'three-hot-air-balloons-flying-over-a-river-rcGU1VUgLos', 'Tanzania Wild Sky', 'Hot air balloons drifting over a river on the African plains' ), 'destination-africa' ),
		array( 'Asia', 'The icons you’ve dreamed of, and the places you haven’t heard of yet.', array( 'photo-1528127269322-539801943592', 'high-angle-photography-of-boats-on-water-near-hill-during-daytime-vcu-OZBxxRk', 'Ammie Ngo', 'Boats among the limestone islands of Halong Bay, Vietnam' ), 'destination-asia' ),
		array( 'South Pacific', 'Island time, in its purest form.', array( 'photo-1580725869538-9b164c27c44f', 'green-mountain-beside-body-of-water-under-blue-sky-during-daytime-SjCHKiGVWH4', 'Damien Chaudet', 'Green peak rising above the blue lagoon of Bora Bora, French Polynesia' ), 'destination-south-pacific' ),
		array( 'Antarctica', 'Another world entirely.', array( 'photo-1563373799-96c16daef312', 'boat-near-ice-mountain-WA99SpVruUc', 'James Eades', 'A small boat beside a towering iceberg in Antarctica' ), 'destination-antarctica' ),
		array( 'Central & South America', 'From Mayan temples to star-filled deserts and the roar of the falls.', array( 'photo-1526392060635-9d6019884377', 'machu-picchu-ruins-among-misty-mountains-4hMET7vYTAQ', 'Willian Justen de Vasconcellos', 'The Inca terraces of Machu Picchu among misty mountains, Peru' ), 'destination-central-south-america' ),
		array( 'Australia & New Zealand', 'Big skies, open roads, and adventure at every turn.', array( 'photo-1529108190281-9a4f620bc2d8', 'uluru-rock-formation-in-australia-1GFUOji-yck', 'Photoholgic', 'Uluru glowing red above the desert plain, Australia' ), 'destination-australia-new-zealand' ),
		array( 'USA & Canada', 'Whatever you’re dreaming of, it’s here: big wilderness, warm welcomes, and room to breathe.', array( 'photo-1589314126779-44d8f89f5eee', 'gray-concrete-road-between-brown-mountains-under-blue-sky-during-daytime-Hgerap2hcXg', 'Halie West', 'Open road running towards the red rock buttes of Monument Valley, USA' ), 'destination-usa-canada' ),
	),

	// Experiences: as destinations. Expedition Cruise, Ski and Wellness are drafts for Katherine to check.
	'experiences'  => array(
		array( 'Honeymoons & Celebrations', 'A honeymoon is a pause between the celebration and the life that follows.', array( 'photo-1738762932370-468a90e0ff68', 'the-water-is-crystal-blue-and-clear-and-there-are-huts-in-the-water-oSIoto5nhqU', 'Roméo A.', 'Overwater bungalows in a crystal-clear lagoon' ), 'experience-honeymoons' ),
		array( 'Family Safaris & Adventures', 'Holidays that work for every generation, with guides who know how to keep children captivated.', array( 'photo-1581852017103-68ac65514cf7', 'brown-elephant-on-green-grass-field-during-daytime-P7L5011nD5s', 'Wolfgang Hasselmann', 'Elephant on green grassland' ), 'experience-safaris' ),
		array( 'Crewed Yachts & Private Charters', 'Your own yacht, your own crew and a new view every morning.', array( 'photo-1781872324499-e51350ed640e', 'a-luxurious-white-yacht-moored-in-a-scenic-bay-VkplOkPf59g', 'Michal Vrba', 'White motor yacht moored in a scenic bay' ), 'experience-yachts' ),
		array( 'Villa Stays', 'A home of your own in a beautiful location, with as much or as little help as you like.', array( 'photo-1789687433997-c3cfb65e3387', 'swimming-pool-at-tropical-villa-pAefuFxKI-4', 'Hector Evertz', 'Private villa pool reflecting palm trees at dusk, with the sea beyond' ), 'experience-villas' ),
		array( 'Grand Rail Journeys', 'Slow travel at its most glamorous, from the Alps to the African bush.', array( 'photo-1758473439537-e5144e93782b', 'a-train-travels-alongside-a-river-through-a-forest-Ts-wAm4uMEU', 'Alan Ko', 'The Rocky Mountaineer train running beside a river through forest near Banff, Canada', '0,2400,4609,4440' ), 'experience-rail' ),
		array( 'Private Jets', 'Your schedule, your guests, and the shortest route to somewhere wonderful.', array( 'photo-1474302770737-173ee21bab63', 'private-jet-on-tarmac-at-sunset-6w_dYdazo20', 'Chris Leipelt', 'Private jet on the tarmac at sunset' ), 'experience-jets' ),
		array( 'Sporting Journeys & VIP Events', 'The best seats in the house, and a wonderful trip around them.', array( 'austin-f1-first-lap.jpg', '“First lap: still packed at turn 15”', 'pedrik', 'Six Formula 1 cars packed together through a corner on the first lap of the 2016 United States Grand Prix in Austin, Texas', 'https://commons.wikimedia.org/wiki/File:First_lap-_still_packed_at_turn_15_(30528897485).jpg', 'https://creativecommons.org/licenses/by/2.0' ), 'experience-sport' ),
		array( 'Expedition Cruise', 'Small ships, expert guides and landings by inflatable boat, from Antarctica to the Galápagos.', array( 'photo-1703178650419-7dac0606db6f', 'a-cruise-ship-with-a-mountain-in-the-background-iqmMCrpoRJU', 'Lloyd Kimball', 'View along a ship’s deck to snow-covered mountains in the Lemaire Channel, Antarctica' ), 'experience-expedition-cruise' ),
		array( 'Ski', 'The right village, the right chalet and every lesson, lift pass and long lunch arranged before you arrive.', array( 'photo-1610803523148-a0052fa341bb', 'brown-wooden-house-on-snow-covered-mountain-during-daytime-BTQWx51keUY', 'Baptx', 'Wooden chalet under deep snow in Les Gets, French Alps' ), 'experience-ski' ),
		array( 'Wellness', 'Time to rest, properly: restorative retreats, exceptional spas and beautiful places with nothing in the diary.', array( 'photo-1697898109117-cb8847116f8d', 'a-person-doing-a-yoga-pose-on-a-dock-aQhSAwWTzEY', 'Matheen Faiz', 'Yoga at sunset on a wooden deck over the sea in the Maldives', '0,720,5971,2900' ), 'experience-wellness' ),
	),

	// Photos within the text: <!-- kspt-photo:key --> in a body file marks the place.
	'inline'       => array(
		'honeymoon-pool'      => array( 'photo-1633503750131-068cee6ef258', 'a-man-and-a-woman-are-sitting-in-the-water-iPqIfcfMOms', 'Nabit Photos', 'Couple looking out to sea from the edge of an infinity pool', '0,900,2764,1843' ),
		'honeymoon-giraffe'   => array( 'photo-1515914560649-8fe5d631aa62', 'woman-looking-at-brown-giraffe-with-reflection-on-water-B_Asz7tHO6g', 'Robin Stuart', 'Woman beside a lodge pool at sunset watching a giraffe' ),
		'safari-rhinos'       => array( 'photo-1507476023592-4768ab885969', 'two-gray-rhinoceros-6pcLWutT4_s', 'Simon Greenwood', 'Two white rhinos grazing side by side' ),
		'safari-lion'         => array( 'photo-1709402606682-400133d92ab2', 'a-safari-vehicle-with-passengers-and-a-lion-RtZUgho6x-s', 'Meg von Haartman', 'A lion walking past an open safari vehicle at sunset' ),
		'safari-lodge'        => array( 'photo-1781039869379-5561fe260d26', 'illuminated-safari-lodge-with-a-pool-at-dusk-Gq9DqlF2H7I', 'Rafael Peier', 'Thatched safari lodge lit by lanterns beside a pool at dusk' ),
		'safari-elephants'    => array( 'photo-1548523507-fe3c0f2ed39d', 'family-of-elephant-on-safari-X18LDfQnDII', 'Justin Porter', 'Elephant family with calves crossing golden grassland' ),
		'yacht-couple'        => array( 'photo-1599582350162-83106f579198', 'couple-sitting-on-white-boat-during-daytime-1f1UtJIjkTs', 'Lux Charters', 'Couple sharing champagne on the stern of a motor yacht under way' ),
		'yacht-gulet'         => array( 'photo-1711143965967-d1e451ec555b', 'a-couple-of-boats-floating-on-top-of-a-body-of-water-EOkcvEcfndI', 'Scorn Pion', 'Two-masted yacht and a catamaran at anchor in a quiet bay at sunset' ),
		'villa-table'         => array( 'photo-1689781307118-030db9290d38', 'a-table-set-up-for-a-meal-under-a-pergolated-roof-z9MAxYlXv3s', 'Steffen Lemmerzahl', 'Long table laid for lunch under a vine-covered pergola' ),
		'villa-pool'          => array( 'photo-1699394577167-63e4ee738b43', 'a-pool-surrounded-by-a-lush-green-hillside-o6kjBmYeV34', 'Meg von Haartman', 'Villa pool edged with flowers, looking over vineyards and olive trees' ),
		'rail-alps'           => array( 'photo-1553670590-f58a6135f69e', 'red-and-white-train-near-green-field-viewing-mountain-and-green-trees-WFw303fx_dY', 'Andri S.', 'Red train curving through pine forest below snow-capped Alpine peaks' ),
		'rail-carriage'       => array( 'photo-1633084071043-7fb96fe530b1', 'a-train-car-filled-with-lots-of-wooden-furniture-yheaGy3-m9E', 'Florian Marette', 'Wing armchairs and decorative glass panels in a wood-panelled vintage train carriage', '0,1400,3355,2237' ),
		'jet-cabin'           => array( 'photo-1625513123245-fcb02d69ad12', 'private-jet-cabin-with-leather-seats-xG-pV6Eu-bE', 'Yaroslav Muzychenko', 'Cream leather seats in a private jet cabin' ),
		'jet-bush'            => array( 'photo-1695302938665-1853a2c35994', 'a-small-plane-sitting-on-top-of-a-dirt-field-uLc8TQKpvbM', 'Aron Marinelli', 'Light aircraft waiting on a dirt airstrip in the African bush' ),
		'sport-stadium'       => array( 'photo-1693073410934-5e45e31a6b5c', 'a-large-stadium-filled-with-lots-of-people-xYuWNp26AXc', 'Billy Brodzinski', 'A packed rugby stadium during the pre-match ceremony' ),
		'sport-polo'          => array( 'photo-1516756953057-acad3b3d8d2d', 'shallow-focus-photography-of-two-man-competing-at-the-polo-pony-m1uT_XHsTQM', 'Paul Chambers', 'Two polo players riding for the ball' ),
		'europe-dubrovnik'    => array( 'photo-1555990793-da11153b2473', 'aerial-view-of-buildings-near-ocean-fWtJvFqyUQQ', 'Spencer Davis', 'Terracotta roofs and sea walls of Dubrovnik’s old town from above' ),
		'europe-aurora'       => array( 'photo-1736630206059-0d5bad6c48d7', 'a-cabin-in-the-snow-with-a-green-aurora-bore-in-the-sky-wsBmnv6H0m0', 'Adam Viski', 'Northern lights above a snow-covered cabin' ),
		'europe-santorini'    => array( 'photo-1580502304784-8985b7eb7260', 'white-buildings-on-oia-cliffside-6N2mSJsKTtA', 'James Ting', 'White buildings on the Oia cliffside in Santorini' ),
		'io-seaplane'         => array( 'photo-1550259979-ffa0383e2b5e', 'plane-land-on-water-eJDTbRkMVWM', 'Ekmed Ali', 'Seaplane on the water in the Maldives' ),
		'io-sigiriya'         => array( 'photo-1612862862126-865765df2ded', 'sigiriya-rock-fortress-in-sri-lanka-smUAKwMT8XA', 'Dylan Shaw', 'Sigiriya rock fortress rising above the forest, Sri Lanka' ),
		'io-train'            => array( 'photo-1566296314736-6eaac1ca0cb9', 'blue-train-on-nine-arches-bridge-jpTT_SAU034', 'Hendrik Cornelissen', 'Blue train crossing the Nine Arches Bridge near Ella, Sri Lanka' ),
		'io-taj'              => array( 'photo-1762999823430-8a1aa4ffc1a4', 'taj-mahal-monument-emerges-from-morning-mist-fU_RObkfzSs', 'qin liu', 'The Taj Mahal emerging from mist in golden light' ),
		'africa-falls'        => array( 'photo-1618811308896-d279d72fdf4d', 'waterfalls-on-brown-rocky-mountain-during-sunset-QHH3WH1ZBsk', 'Sammy Wong', 'Victoria Falls plunging into its gorge at sunset' ),
		'africa-migration'    => array( 'photo-1564101160531-4838e8a5f4e7', 'wildebeest-herd-crossing-savanna-river-1pZJqQlgpsY', 'Jorge Tung', 'Wildebeest herd crossing a river during the migration' ),
		'africa-namibia'      => array( 'photo-1559160581-44bd4222d397', 'withered-trees-under-clear-blue-sky-S2Q5mdOrrVc', 'Ashim D’Silva', 'Ancient dead trees below red dunes in Namibia' ),
		'asia-bhutan'         => array( 'photo-1553351234-d0eb4feecb93', 'white-and-brown-house-on-mountain-6aP9EGsYE3s', 'Sam Power', 'The Tiger’s Nest monastery clinging to a cliff in Bhutan' ),
		'asia-orangutan'      => array( 'photo-1690668107430-6529392858b0', 'an-orangutan-hanging-from-a-rope-in-a-forest-bRZz9qhHp-M', 'Tim Morgan', 'Orangutan in green rainforest, one arm raised to a rope' ),
		'sp-bungalows'        => array( 'photo-1589197331516-4d84b72ebde3', 'aerial-view-of-white-and-gray-boat-on-sea-during-daytime-LFRUK7mslpk', 'Thomas Stadler', 'Overwater bungalows in a turquoise lagoon, seen from above' ),
		'sp-island'           => array( 'photo-1676405328043-85738f8473ba', 'an-aerial-view-of-an-island-in-the-middle-of-the-ocean-rfppBUhQz2Q', 'Tom Donders', 'Tropical island and reef from the air' ),
		'antarctica-penguins' => array( 'photo-1775230232040-0ddd563118e2', 'penguins-waddle-up-a-snowy-slope-towards-icy-mountains-8sK836wQ49c', 'Jean Pierre Cabán', 'Penguins walking up a snowy slope below icy mountains' ),
		'antarctica-zodiac'   => array( 'photo-1672612837795-993be4e8bc0d', 'a-group-of-people-in-a-boat-in-front-of-a-mountain-Xodpk0gAJzI', 'Xuyu Chi', 'Travellers in an inflatable boat below snow-covered peaks' ),
		'csa-uyuni'           => array( 'photo-1517706598116-51e85d33db24', 'people-standing-near-silver-suv-1HpQU1evGK8', 'scott dukette', 'The Uyuni salt flats in Bolivia reflecting the sky like a mirror', '0,800,3024,2016' ),
		'csa-iguazu'          => array( 'photo-1781041004648-70c05949c841', 'iguazu-falls-with-a-rainbow-under-a-clear-blue-sky-9EYbZDuytvY', 'Rafael Peier', 'Iguazú Falls with a rainbow above the forest' ),
		'csa-galapagos'       => array( 'photo-1595517930215-d2778a56ac93', 'sea-lion-on-white-sand-during-daytime-w55TgHidHoE', 'Amy Perez', 'Sea lion on white sand in the Galápagos Islands' ),
		'anz-quokka'          => array( 'photo-1741015363577-7e625f060fea', 'a-cute-quokka-approaches-the-camera-G5ESWJPxieg', 'Hongbin', 'A quokka coming up to the camera', '0,700,3012,2008' ),
		'anz-sydney'          => array( 'photo-1759791469476-603f332c3d00', 'sydney-harbour-bridge-and-opera-house-at-sunrise-Qoa0_qlwEOs', 'Stephen Sandford', 'Sydney Harbour Bridge and Opera House at sunrise' ),
		'anz-milford'         => array( 'photo-1591640040362-f55d95a6b2bc', 'body-of-water-near-mountain-under-blue-sky-during-daytime-oXgPDa0OtAk', 'Sébastien Goldberg', 'Mitre Peak rising from Milford Sound, New Zealand' ),
		'usa-new-york'        => array( 'photo-1485871981521-5b1fd3805eee', 'landscape-photo-of-new-york-empire-state-building-5omwAMDxmkU', 'Michael Discenza', 'The Empire State Building above the New York skyline' ),
		'usa-new-england'     => array( 'photo-1668588778641-372a33b43d39', 'a-white-building-with-a-steeple-surrounded-by-trees-and-a-hill-with-orange-and-yellow-leaves-uZi8g-Z_j30', 'Abhi Verma', 'White steepled church among autumn trees', '0,1950,5153,3435' ),
		'canada-moraine'      => array( 'photo-1503614472-8c93d56e92ce', 'scenery-of-mountain-oMneOBYhJxY', 'John Lee', 'Turquoise Moraine Lake below the peaks of the Canadian Rockies' ),
	),

	// Entries renamed on 29 December 2026: new title => [ old title, old slug ].
	'renamed'      => array(
		'Crewed Yachts & Private Charters' => array( 'Yachts & Private Charters', 'yachts-private-charters' ),
		'Villa Stays'                      => array( 'Villas & Private Homes', 'villas-private-homes' ),
		'Private Jets'                     => array( 'Private Aviation', 'private-aviation' ),
	),

	// Excerpts of the first draft, replaced by Katherine's own lines while nobody has edited them.
	'old_excerpts' => array(
		'Milestones deserve more than a nice hotel. Surprise dinners, private islands and moments planned to the minute.',
		'Holidays that work for every generation, with guides who know how to keep children spellbound.',
		'Crewed yachts and gulets along the Amalfi Coast, the Greek islands and beyond.',
		'Fully staffed villas and exclusive-use estates for families and friends who want space together.',
		'Multi-centre journeys made effortless with private jets and seaplane transfers.',
	),

	// The first draft's place pages, replaced by the nine destinations: old slug => new slug.
	'old_places'   => array(
		'amalfi-coast'     => 'europe',
		'santorini'        => 'europe',
		'lake-como'        => 'europe',
		'tuscany'          => 'europe',
		'the-maldives'     => 'india-the-indian-ocean',
		'east-africa'      => 'africa',
		'japan'            => 'asia',
		'french-polynesia' => 'south-pacific',
		'patagonia'        => 'central-south-america',
	),

	// Postcards: [ title, slug, excerpt, publish date, photo, body file in includes/content/ ].
	// Katherine's own writing, lightly proofread. Photos are stock until hers arrive, so
	// the alt text describes the picture and never claims to show her trip.
	'posts'        => array(
		array( 'The Maldives – Made for Island Hopping!', 'maldives-island-hopping', 'Why settle for one island when you can experience three? My advice on island hopping across the North, South and Baa Atolls.', '-1 minute', array( 'photo-1632904034291-021bf214b4e2', 'an-aerial-view-of-an-island-in-the-middle-of-the-ocean-T9xuc2jbKBA', 'Nabit Photos', 'Aerial view of a Maldives island with a white sandbar and overwater villas' ), 'postcard-maldives' ),
		array( 'Uganda – The Pearl of Africa: A Journey That Took My Breath Away', 'uganda-pearl-of-africa', 'Mountain gorillas in Bwindi, chimpanzees, Murchison Falls and the warmest of welcomes: the journey that completely stole my heart.', '-2 minutes', array( 'photo-1557446125-1407c9264ff0', 'black-gorilla-near-green-plants-qSSAO8Rn6ic', 'Leila Boujnane', 'Mountain gorilla in Bwindi Impenetrable National Park, Uganda' ), 'postcard-uganda' ),
		array( 'It Pays to Plan in Puglia', 'it-pays-to-plan-in-puglia', 'Two bases, a private boat trip and a chef at the villa: what I learnt about planning a family holiday in southern Italy.', '-3 minutes', array( 'photo-1616086017992-9cb7b4bd1a61', 'boats-on-dock-near-buildings-during-daytime-bIUIhzGo8_U', 'Luca Dimola', 'Fishing boats in the old harbour at Monopoli, Puglia' ), 'postcard-puglia' ),
	),

	// Slugs of the first draft's sample postcards, moved to the Bin once the real ones are in.
	'old_samples'  => array( 'chasing-the-northern-lights-in-comfort', 'kyoto-in-the-quiet-season', 'venice-after-the-day-trippers-leave' ),

	// Testimonials: [ name, quote, trip, optional shorter version for the carousel ]. All
	// genuine client words. Two different trips can share a client name.
	'testimonials' => array(
		array( 'Mr & Mrs F', "Well, what a trip, Katherine. We had the most amazing time and India delivered on all levels.\n\nThe schedule was just perfect, and every step of the way was immaculately executed. I don’t think I’ve ever had to do so little thinking on a holiday as everything was organised for us. Quite heavenly!\n\nAll operators and representatives were excellent. A huge thank you Katherine for all your hard work and attention to detail. We are already planning to go to Southern India next year so we will be in touch!!", 'India', 'We had the most amazing time and India delivered on all levels. The schedule was just perfect, and every step of the way was immaculately executed. … We are already planning to go to Southern India next year so we will be in touch!!' ),
		array( 'Mr & Mrs P', "Hi Katherine,\n\nWe just got back from our city break to New York - it was fantastic, and all the arrangements you made worked like clockwork.\n\nThank you for coming back to us with the idea that a slight alteration of our dates could get us amazing flatbed business class seats on Aer Lingus, for less than Premium economy on another airline! The best thing ever!\n\nI can’t thank you enough for all the brilliant organisation, as always, it makes our trips so easy and carefree to go on.\n\nWill be coming back to you for our trips for next year; thank you for already sending me out your recommendations - they all look great; I want to do them all!", 'City break to New York', 'We just got back from our city break to New York - it was fantastic, and all the arrangements you made worked like clockwork. … I can’t thank you enough for all the brilliant organisation, as always, it makes our trips so easy and carefree to go on.' ),
		array( 'Mr & Mrs W', "Katherine! A huge thank you for organising our family trip to Lapland. We have had the most incredible and magical few days searching for Santa and now have memories to last us a lifetime!\n\nThank you so much xxx", 'Family trip to Lapland' ),
		array( 'Mr & Mrs O', "Hi Katherine,\n\nCorfu was great! My feedback is all positive! I honestly can’t recommend the hotel enough. Every single member of staff was amazing.\n\nThe inclusions were great. The food was of a really high standard. There was no pickiness about only having one main or only being able to eat in certain places. Even one night when two of my children wanted another main course because it was so delicious, the answer was always yes!\n\nThe sea was so clear and warm, and we loved our boat day which obviously we paid extra for but still was really good value. I don’t think there’s anything I can say that was negative at all. Any minor issues were ironed out swiftly by the hotel team.\n\nI’m so grateful for all your help and perfect recommendations.", 'Family holiday in Corfu', 'Corfu was great! My feedback is all positive! I honestly can’t recommend the hotel enough. Every single member of staff was amazing. … I’m so grateful for all your help and perfect recommendations.' ),
		array( 'Mr & Mrs M', "If anyone is looking to book a holiday we would highly recommend and suggest speaking with Katherine.\n\nShe has gone over and above in terms of special requirements needed for our son on holiday. She was extremely competitive in terms of the price.\n\nPersonally, I won’t book with anyone else now. Fantastic level of customer service and we haven’t even gone yet!", 'Family holiday, written before they travelled' ),
		array( 'Tim', "Katherine has been providing travel services for around 10 years to me and my family. We have used Katherine for many short haul holidays (Italy/Greece) as well as more extensive trips such as New Zealand. In addition, Katherine has also provided us with ad hoc travel advice as well as helping us amend flights and resolve travel issues.\n\nKatherine is very professional and excellent at what she does. She is very responsive, proactive and highly customer focused. I cannot recommend her enough and we look forward to continue using her excellent service in the future.", 'Client for ten years: Italy, Greece and New Zealand' ),
		array( 'Mr & Mrs F', 'Hi Katherine, we are having the most incredible time in Kenya. I can hardly put it into words how wonderful it all is. Hotels and staff have all been fantastic and the wildlife just phenomenal!! The hot air flight was an absolute highlight - so thankful you for arranging this for us.', 'Safari and hot-air balloon flight, Kenya' ),
		array( 'Mrs S', "I absolutely LOVED the whole thing..!! We were beautifully looked after by the people on the ground from the moment we got OFF the plane in Cairo, to the Departure area at Luxor Airport.\n\nI think this has been the BEST holiday I've ever had... certainly for a VERY long time! Egypt was everything and more I hoped it would be.\n\nSo - Katherine - this is a VERY BIG THANK YOU for all your suggestions and your brilliant arrangements, and for looking after us SO very well.", 'Egypt, from Cairo to Luxor' ),
		array( 'Tom & Anna', "We had the most amazing time on honeymoon, thank you SO much for all your help in making it the best trip ever! Everything was very very easy - all the transfers, flights etc - thank you!\n\nMauritius was wonderful - perfect opportunity to relax after a full on few weeks. The hotel was great with lots of options of places to sit/eat/drink. We understood why there were so many other couples on honeymoon - it was perfectly designed for it!\n\nWe loved the Safari too - our guide was fantastic and we saw so much (lions, cubs, elephants, cheetahs, rhinos!). Such a fantastic experience and a really lovely place with fab food and service! We can't believe it's all over!! Would love to go back and do it all again!!\n\nThanks again for all your help.", 'Honeymoon: safari and Mauritius' ),
	),

	// Hotlinked in theme patterns; listed here so CREDITS.md is complete.
	'theme_photos' => array(
		array( 'photo-1586974726316-c6302de6a160', 'white-concrete-building-near-body-of-water-during-daytime-ZAPIBe5pbx0', 'Lewis J Goetz', 'Enquiry band' ),
		array( 'photo-1543489822-c49534f3271f', 'infinity-pool-overlooking-blue-bay-XtnNrQYC7ts', 'big.tiny.belly', 'Postcards header' ),
	),
);

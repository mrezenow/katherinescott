<?php
/**
 * Draft content and photography for the first build.
 *
 * Every photo is from Unsplash under the Unsplash License (free for commercial use,
 * attribution appreciated but not required). Copy is placeholder for Katherine to
 * rewrite in her own voice, except the postcards and testimonials, which are genuine.
 *
 * Photo tuple: [ Unsplash file id, Unsplash page slug, photographer, alt text ], or
 * [ 'file' => name, 'alt' => text ] for a picture shipped in assets/images/.
 *
 * @package ks-private-travel
 */

defined( 'ABSPATH' ) || exit;

return array(
	'regions'      => array( 'Europe', 'Indian Ocean', 'Africa', 'Asia', 'South Pacific', 'The Americas' ),

	'pages'        => array(
		'home'         => array( 'Home', 'katherine-scott/home', '', 'Thoughtfully planned luxury holidays, shaped entirely around you, from a travel specialist with thirty years in the industry.', array( 'photo-1612698093158-e07ac200d44e', 'colorful-buildings-on-amalfi-cliffside-1zkHXas1GIo', 'Tom Podmore', 'Colourful houses on the Amalfi cliffside above the sea' ) ),
		'about-me'     => array( 'About Me', 'katherine-scott/about-page', 'page-hero', 'Thirty years in luxury travel, and the reason I now plan every journey personally.', array( 'photo-1596142332133-327e2a0ff006', 'vineyard-rows-on-tuscan-hillside-pnigODapPek', 'Johny Goerend', 'Vineyard rows on a Tuscan hillside' ) ),
		'experiences'  => array( 'Experiences', 'katherine-scott/experiences-page', 'page-hero', 'Honeymoons, family safaris, private yachts and grand rail journeys, each designed around how you want to feel.', array( 'photo-1561501900-3701fa6a0864', 'building-with-infinity-pool-MA82mPIZeGI', 'Roberto Nickson', 'Infinity pool at a hillside hotel' ) ),
		'destinations' => array( 'Destinations', 'katherine-scott/destinations-page', 'page-hero', 'From Europe’s most enchanting destinations to the world’s most extraordinary hidden corners. These are the places I know best, and every journey is thoughtfully crafted around you.', array( 'file' => 'destinations-world-map.jpg', 'alt' => 'World map with dotted lines from Yorkshire to nine destinations marked in gold' ) ),
		'postcards'    => array( 'Postcards', '', '', 'Journeys I have taken, hotels I have stayed in and the small details that make a holiday unforgettable.', null ),
		'contact'      => array( 'Contact', 'katherine-scott/contact-page', 'page-hero', 'Start planning your next holiday with Katherine Scott. Share a few details and I will be in touch personally.', array( 'photo-1582719508461-905c673771fd', 'brown-wooden-lounge-chairs-on-brown-wooden-dock-during-daytime-xEaAoizNFV8', 'Sasha Kaunas', 'Wooden loungers on a dock above clear water' ) ),
	),

	'destinations' => array(
		array( 'Amalfi Coast', 'Europe', 'Lemon groves, cliffside villas and a private boat to the grottoes before the crowds arrive.', array( 'photo-1583844056361-4418a8f2a985', 'positano-village-on-amalfi-coast-PkWac9CLWVA', 'Sebastian Leonhardt', 'Positano rising above the sea on the Amalfi Coast' ) ),
		array( 'The Maldives', 'Indian Ocean', 'Overwater villas, house reefs and the art of choosing the right island for you.', array( 'photo-1590523277543-a94d2e4eb00b', 'brown-wooden-cottage-on-blue-body-of-water-during-daytime-k9Zeq6EH_bk', 'Mike Swigunski', 'Overwater villa above a turquoise Maldives lagoon' ) ),
		array( 'East Africa', 'Africa', 'Private conservancies in Kenya and Tanzania, with guides who have tracked the same prides for decades.', array( 'photo-1557050543-4d5f4e07ef46', 'elephant-walking-during-daytime-QJbyG6O0ick', 'Nam Anh', 'Elephant walking across the savannah' ) ),
		array( 'Japan', 'Asia', 'Ryokan stays, private tea ceremonies and the bullet train to Mount Fuji, at a gentler pace.', array( 'photo-1526481280693-3bfa7568e0f3', 'mount-fuji-japan-N4DbvTUDikw', 'David Edelstein', 'Pagoda framed by Mount Fuji in Japan' ) ),
		array( 'Santorini', 'Europe', 'Caldera-view suites, sunset sailing and island-hopping to quieter Cycladic neighbours.', array( 'photo-1580502304784-8985b7eb7260', 'white-buildings-on-oia-cliffside-6N2mSJsKTtA', 'James Ting', 'White buildings on the Oia cliffside in Santorini' ) ),
		array( 'French Polynesia', 'South Pacific', 'Bora Bora, Moorea and the Tuamotus: lagoons so clear the boats appear to float.', array( 'photo-1706461168280-da6986cd91ec', 'an-aerial-view-of-a-tropical-island-in-the-middle-of-the-ocean-pdjx5z2fpr0', 'Fabien BELLANGER', 'Aerial view of a tropical island ringed by lagoon' ) ),
		array( 'Lake Como', 'Europe', 'Grand villas, private launches and long lunches on the water.', array( 'photo-1664433451451-11337deef597', 'a-small-island-with-villa-del-balbianello-on-it-32oHXq6phvA', 'Stanislav Gulei', 'Villa del Balbianello on its promontory on Lake Como' ) ),
		array( 'Tuscany', 'Europe', 'Restored farmhouses, private cellar visits and the back roads between hill towns.', array( 'photo-1518098268026-4e89f1a2cd8e', 'winding-road-in-tuscany-hills-r9RW20TrQ0Y', 'Luca Micheli', 'Cypress-lined road winding through the Tuscan hills' ) ),
		array( 'Patagonia', 'The Americas', 'Glaciers, granite towers and design-led lodges at the end of the world.', array( 'photo-1558517286-8a9cb0b8c793', 'landscape-photography-of-mountain-near-body-of-water-H3oXiq7_bII', 'Snowscat', 'Mountains rising above a lake in Patagonia' ) ),
	),

	'experiences'  => array(
		array( 'Honeymoons & Celebrations', 'Milestones deserve more than a nice hotel. Surprise dinners, private islands and moments planned to the minute.', array( 'photo-1738762932370-468a90e0ff68', 'the-water-is-crystal-blue-and-clear-and-there-are-huts-in-the-water-oSIoto5nhqU', 'Roméo A.', 'Overwater bungalows in a crystal-clear lagoon' ) ),
		array( 'Family Safaris & Adventures', 'Holidays that work for every generation, with guides who know how to keep children spellbound.', array( 'photo-1581852017103-68ac65514cf7', 'brown-elephant-on-green-grass-field-during-daytime-P7L5011nD5s', 'Wolfgang Hasselmann', 'Elephant on green grassland' ) ),
		array( 'Yachts & Private Charters', 'Crewed yachts and gulets along the Amalfi Coast, the Greek islands and beyond.', array( 'photo-1781872324499-e51350ed640e', 'a-luxurious-white-yacht-moored-in-a-scenic-bay-VkplOkPf59g', 'Michal Vrba', 'White motor yacht moored in a scenic bay' ) ),
		array( 'Villas & Private Homes', 'Fully staffed villas and exclusive-use estates for families and friends who want space together.', array( 'photo-1789687433997-c3cfb65e3387', 'swimming-pool-at-tropical-villa-pAefuFxKI-4', 'Hector Evertz', 'Private villa pool reflecting palm trees at dusk, with the sea beyond' ) ),
		array( 'Grand Rail Journeys', 'Slow travel at its most glamorous, from the Alps to the African bush.', array( 'photo-1633084071043-7fb96fe530b1', 'a-train-car-filled-with-lots-of-wooden-furniture-yheaGy3-m9E', 'Florian Marette', 'Wing armchairs and decorative glass panels in a wood-panelled vintage train carriage' ) ),
		array( 'Private Aviation', 'Multi-centre journeys made effortless with private jets and seaplane transfers.', array( 'photo-1474302770737-173ee21bab63', 'private-jet-on-tarmac-at-sunset-6w_dYdazo20', 'Chris Leipelt', 'Private jet on the tarmac at sunset' ) ),
		// The fourth item names a body file in includes/content/. Draft copy for Katherine to check.
		array( 'Expedition Cruise', 'Small ships, expert guides and landings by inflatable boat, from Antarctica to the Galápagos.', array( 'photo-1703178650419-7dac0606db6f', 'a-cruise-ship-with-a-mountain-in-the-background-iqmMCrpoRJU', 'Lloyd Kimball', 'View along a ship’s deck to snow-covered mountains in the Lemaire Channel, Antarctica' ), 'experience-expedition-cruise' ),
		array( 'Ski', 'The right village, the right chalet and every lesson, lift pass and long lunch arranged before you arrive.', array( 'photo-1610803523148-a0052fa341bb', 'brown-wooden-house-on-snow-covered-mountain-during-daytime-BTQWx51keUY', 'Baptx', 'Wooden chalet under deep snow in Les Gets, French Alps' ), 'experience-ski' ),
		array( 'Wellness', 'Time to rest, properly: restorative retreats, exceptional spas and beautiful places with nothing in the diary.', array( 'photo-1676302144341-10563603f99a', 'a-large-indoor-swimming-pool-with-a-view-of-the-trees-ls2i2Mh0M4Q', 'Patrick Robert Doyle', 'Indoor spa pool with tall windows looking out to trees' ), 'experience-wellness' ),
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

	// Testimonials: [ name, quote, trip ]. All genuine client words, added whenever
	// missing (matched by name). Shown in this order.
	'testimonials' => array(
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

<?php
/*
 * Starting content. The destinations are public facts about Kerala. The packages, itineraries,
 * inclusions and vehicle list are DRAFTS for Kalpak Holidays to check and edit in the admin panel.
 * Prices, rates, contact details and reviews are left empty on purpose.
 */
$photo = fn($n) => "assets/img/photos/$n.webp";
$cab = fn($n) => "assets/img/cabs/$n.svg";

$dest = fn($slug, $name, $ml, $cat, $tag, $time, $lat, $lng, $desc, $see, $do, $gallery = []) => [
    'slug' => $slug, 'name' => $name, 'name_ml' => $ml, 'category' => $cat, 'tagline' => $tag, 'best_time' => $time, 'lat' => $lat, 'lng' => $lng,
    'description' => $desc, 'attractions' => $see, 'highlights' => $do, 'image' => "assets/img/photos/$slug.webp", 'gallery' => implode("\n", array_map(fn($n) => "assets/img/photos/$n.webp", $gallery)), 'featured' => 1,
];

$inc = "Hotel stay for every night of the trip\nDaily breakfast\nPrivate cab with driver for the whole route\nPickup and drop at the airport or railway station\nFuel, toll, parking and driver allowance";
$exc = "Flights and train tickets\nEntry tickets and activities\nLunch and dinner, unless listed\nPersonal expenses";
$pack = fn($slug, $title, $n, $d, $theme, $places, $image, $sum, $high, $days, $x = []) => $x + [
    'type' => 'tour', 'slug' => $slug, 'title' => $title, 'nights' => $n, 'days' => $d, 'theme' => $theme, 'places' => $places, 'image' => $image,
    'summary' => $sum, 'highlights' => $high, 'itinerary' => $days, 'inclusions' => $inc, 'exclusions' => $exc, 'featured' => 0,
];
$ayurInc = "Stay for every night\nVegetarian meals planned around the treatment\nConsultation with an Ayurveda doctor\nDaily treatments as advised\nPickup and drop";
$groupInc = "Coach or tempo traveller for the whole group\nTwin or triple sharing rooms\nBreakfast and dinner\nA tour coordinator with the group\nToll, parking and driver allowance";

return [
    'destinations' => [
        $dest('munnar', 'Munnar', 'മൂന്നാർ', 'hills', 'Tea hills above the clouds', 'September to May', '10.089', '77.060',
            "Munnar sits at about 1,600 metres in the Western Ghats, where tea gardens cover the slopes in every direction. Mornings start in mist and clear into long views.\n\nTwo nights is enough for the main viewpoints. Three lets you slow down.",
            "Eravikulam National Park\nTop Station\nMattupetty Dam\nTea Museum\nAttukad Waterfalls", "Walk through a working tea garden\nLook for the Nilgiri tahr at Eravikulam\nDrive up to Top Station for sunrise", ['munnar-2', 'munnar-3']),
        $dest('alleppey', 'Alleppey', 'ആലപ്പുഴ', 'backwaters', 'A night on a houseboat', 'October to March', '9.498', '76.339',
            "Alleppey, also called Alappuzha, is where the canals, paddy fields and lagoons of the backwaters meet the sea. Life here happens at the water's edge.\n\nMost people stay one night on a houseboat, which leaves around noon and returns the next morning.",
            "Vembanad Lake\nKuttanad paddy fields\nAlappuzha Beach and pier\nMarari Beach nearby", "Sleep on a kettuvallam houseboat\nTake a small canoe into the narrow canals\nSee the Nehru Trophy Boat Race in August", ['alleppey-2', 'alleppey-3']),
        $dest('thekkady', 'Thekkady', 'തേക്കടി', 'wildlife', 'Elephants by Periyar lake', 'October to April', '9.603', '77.161',
            "Thekkady is the gateway to the Periyar Tiger Reserve. A lake runs through the forest, and elephants, deer and wild boar come down to drink.\n\nThe town of Kumily next to it is the place to buy pepper, cardamom and cinnamon.",
            "Periyar Tiger Reserve\nPeriyar Lake\nKumily spice gardens\nChellarkovil viewpoint", "Take the boat ride on Periyar Lake\nJoin a guided forest walk\nVisit a spice garden", ['thekkady-2']),
        $dest('fort-kochi', 'Fort Kochi', 'ഫോർട്ട് കൊച്ചി', 'culture', 'Fishing nets and old streets', 'October to March', '9.966', '76.242',
            "Fort Kochi carries traces of Portuguese, Dutch and British rule in one small, walkable quarter. The Chinese fishing nets still work along the shore.\n\nIt is a good first or last night, about an hour and a half from Kochi airport.",
            "Chinese fishing nets\nMattancherry Palace\nParadesi Synagogue\nSt Francis Church\nJew Town", "Watch the nets at sunset\nSee a Kathakali performance\nWalk the street art lanes"),
        $dest('varkala', 'Varkala', 'വർക്കല', 'beaches', 'Red cliffs over the sea', 'October to March', '8.738', '76.716',
            "At Varkala the red laterite cliff drops straight to the beach, with cafés and a walking path along the top. It is one of the few places in Kerala where cliffs meet the Arabian Sea.\n\nThe Janardanaswamy Temple nearby makes it a place of pilgrimage too.",
            "Varkala Cliff\nPapanasam Beach\nJanardanaswamy Temple\nKappil Lake", "Walk the cliff path at sunset\nSwim at Papanasam\nVisit Kappil, where lake and sea nearly touch", ['varkala-2', 'varkala-3']),
        $dest('kovalam', 'Kovalam', 'കോവളം', 'beaches', 'Crescent bays and a lighthouse', 'September to March', '8.402', '76.979',
            "Kovalam is a run of crescent beaches half an hour from Trivandrum, watched over by a red and white lighthouse.\n\nIt suits families and anyone who wants a beach with a city close by.",
            "Lighthouse Beach\nVizhinjam Lighthouse\nHawah Beach\nPadmanabhaswamy Temple, Trivandrum", "Climb the lighthouse\nTry a surf lesson\nTake a day trip to Poovar", ['kovalam-2']),
        $dest('wayanad', 'Wayanad', 'വയനാട്', 'hills', 'Forest, waterfalls and caves', 'October to May', '11.610', '76.083',
            "Wayanad is the green high country of north Kerala, with coffee estates, forest and waterfalls. It is quieter than Munnar and easy to reach from Kozhikode.\n\nEdakkal Caves hold rock engravings thousands of years old.",
            "Edakkal Caves\nBanasura Sagar Dam\nChembra Peak\nPookode Lake\nWayanad Wildlife Sanctuary", "Climb to Edakkal Caves\nStay on a coffee estate\nBoat on Pookode Lake", ['wayanad-2', 'wayanad-3', 'wayanad-4']),
        $dest('kumarakom', 'Kumarakom', 'കുമരകം', 'backwaters', 'Quiet water and birds', 'November to February', '9.617', '76.431',
            "Kumarakom is a cluster of small islands on Vembanad Lake, slower and quieter than Alleppey across the water.\n\nMigratory birds arrive from November, and the sanctuary is best early in the morning.",
            "Kumarakom Bird Sanctuary\nVembanad Lake\nPathiramanal Island", "Watch birds at first light\nTake a shikara ride on the lake\nEat karimeen fresh from the lake", ['kumarakom-2', 'kumarakom-3']),
        $dest('vagamon', 'Vagamon', 'വാഗമൺ', 'hills', 'Meadows and pine forest', 'September to May', '9.686', '76.905',
            "Vagamon is a small hill station of rolling meadows and planted pine forest, at about 1,100 metres.\n\nIt works well as a day out, or a night between Kumarakom and Thekkady.",
            "Vagamon Meadows\nPine Forest\nThangal Para\nMarmala Waterfall", "Walk the meadows\nPicnic in the pine forest\nTry paragliding in season", ['vagamon-2']),
        $dest('thrissur', 'Thrissur', 'തൃശൂർ', 'culture', 'Temples, drums and Pooram', 'October to May', '10.525', '76.214',
            "Thrissur is known as the cultural capital of Kerala. The city circles the Vadakkunnathan Temple, and every April or May it fills for Thrissur Pooram.\n\nAthirappilly, Kerala's best-known waterfall, is within reach on the same trip.",
            "Vadakkunnathan Temple\nThrissur Pooram\nAthirappilly Falls\nKerala Kalamandalam", "Be there for Pooram\nSee Athirappilly Falls\nWatch students train at Kalamandalam", ['athirappilly', 'thrissur-2']),
        $dest('marari', 'Marari', 'മാരാരി', 'beaches', 'A fishing village beach', 'October to March', '9.601', '76.298',
            "Marari is a long, calm stretch of sand beside a fishing village, 11 kilometres from Alleppey.\n\nThere is little to do here, and that is the point.",
            "Marari Beach\nArthunkal Church\nAlleppey backwaters", "Rest under the palms\nWatch the boats come in\nPair it with a houseboat night", ['marari-3', 'marari-2']),
    ],
    'packages' => [
        $pack('munnar-tea-hills', 'Munnar tea hills', 3, 4, 'Hills', 'munnar', $photo('munnar-2'), 'Three nights among the tea gardens, with time for the national park, the dam and Top Station.',
            "Eravikulam National Park\nTea Museum and garden walk\nSunrise at Top Station",
            "Kochi to Munnar | Pickup in Kochi and a scenic drive up, with stops at Cheeyappara and Valara waterfalls.\nEravikulam and the tea gardens | Morning at the national park, then the Tea Museum and a garden walk.\nTop Station | Drive past Mattupetty Dam and Echo Point to Top Station.\nMunnar to Kochi | Breakfast, then the drive down to Kochi for your onward journey.", ['featured' => 1]),
        $pack('classic-kerala', 'Hills, forest and backwaters', 5, 6, 'Family', 'munnar,thekkady,alleppey', $photo('thekkady'), 'The classic first trip: tea country, the Periyar forest and a night on a houseboat.',
            "Tea gardens of Munnar\nBoat ride on Periyar Lake\nA night on a houseboat",
            "Kochi to Munnar | Pickup and drive up through the waterfalls.\nMunnar | Eravikulam National Park, the Tea Museum and Mattupetty.\nMunnar to Thekkady | Drive through cardamom hills and visit a spice garden.\nThekkady | Boat ride on Periyar Lake and a free evening in Kumily.\nThekkady to Alleppey | Board your houseboat around noon and cruise the backwaters.\nAlleppey to Kochi | Breakfast on board, then the drive to Kochi.", ['featured' => 1]),
        $pack('kovalam-beach-stay', 'Kovalam beach stay', 2, 3, 'Beach', 'kovalam', $photo('kovalam-2'), 'A short beach break with the city and its temple close by.',
            "Lighthouse Beach\nPadmanabhaswamy Temple\nOptional Poovar boat trip",
            "Trivandrum to Kovalam | Pickup and a free afternoon on the beach.\nTrivandrum city | Padmanabhaswamy Temple and the Napier Museum, back for sunset at the lighthouse.\nKovalam to Trivandrum | Breakfast and drop.", ['featured' => 1]),
        $pack('alleppey-houseboat', 'Alleppey houseboat night', 1, 2, 'Backwaters', 'alleppey', $photo('alleppey-2'), 'One night on the water, from noon to the next morning.',
            "Private houseboat\nMeals cooked on board\nSunset on Vembanad Lake",
            "Board at Alleppey | Check in around noon, lunch on board and an afternoon cruise.\nMorning on the water | Breakfast and a last short cruise before checkout.", ['inclusions' => "Private houseboat for one night\nLunch, dinner and breakfast on board\nPickup and drop within Alleppey"]),
        $pack('honeymoon-hills-and-water', 'Honeymoon in hills and water', 4, 5, 'Honeymoon', 'munnar,alleppey,marari', $photo('munnar-3'), 'Two nights in Munnar, one on a houseboat and one by the beach at Marari.',
            "Private houseboat for two\nA quiet beach night at Marari\nTea garden walk",
            "Kochi to Munnar | Pickup and drive up.\nMunnar | A slow day among the tea gardens.\nMunnar to Alleppey | Board your houseboat.\nAlleppey to Marari | Check out and head to the beach, 11 kilometres away.\nMarari to Kochi | Breakfast and drop.", ['featured' => 1]),
        $pack('wayanad-weekend', 'Wayanad long weekend', 2, 3, 'Hills', 'wayanad', $photo('wayanad-2'), 'Caves, a dam and coffee country, from Kozhikode.',
            "Edakkal Caves\nBanasura Sagar Dam\nCoffee estate stay",
            "Kozhikode to Wayanad | Climb the ghat road, stop at Lakkidi viewpoint and Pookode Lake.\nCaves and the dam | Edakkal Caves in the morning, Banasura Sagar in the afternoon.\nWayanad to Kozhikode | Breakfast and drop."),
        $pack('kochi-to-kovalam', 'Kerala end to end', 7, 8, 'Family', 'fort-kochi,munnar,thekkady,alleppey,varkala,kovalam', $photo('fort-kochi'), 'Kochi to Kovalam with the hills, forest, backwaters and both southern beaches.',
            "Six destinations in one route\nOne private cab throughout\nStart in Kochi, end in Trivandrum",
            "Fort Kochi | Pickup, the fishing nets and a Kathakali evening.\nKochi to Munnar | Drive up to the tea hills.\nMunnar | Eravikulam and the tea gardens.\nMunnar to Thekkady | Spice garden and an evening in Kumily.\nThekkady to Alleppey | Lake cruise early, then the houseboat.\nAlleppey to Varkala | Down the coast to the cliffs.\nVarkala to Kovalam | A short drive and a beach afternoon.\nTrivandrum | Breakfast and airport drop.", ['gallery' => implode("\n", array_map($photo, ['fort-kochi-2', 'munnar', 'thekkady', 'alleppey', 'varkala', 'kovalam']))]),
        $pack('ayurveda-7-days', 'Seven-day rejuvenation', 6, 7, 'Rejuvenation', 'kovalam', $photo('ayurveda'), 'A full week that begins with a consultation and settles into a daily rhythm of treatment, food and rest.',
            "Doctor's consultation\nDaily oil massage\nYoga each morning",
            "Arrival and consultation | Meet the doctor, who sets your plan.\nDays of treatment | Morning yoga, treatments as advised, simple vegetarian food and rest. This continues to day six.\nDeparture | A closing consultation with advice to take home.", ['type' => 'ayurveda', 'featured' => 1, 'inclusions' => $ayurInc]),
        $pack('ayurveda-weekend', 'Three-day wellness break', 2, 3, 'Relaxation', 'kumarakom', $photo('kumarakom-2'), 'A short reset by the water, easy to add to the end of a tour.',
            "Abhyanga oil massage\nSteam bath\nLakeside stay",
            "Arrive and unwind | Check in and a first massage.\nA full day of rest | Yoga, treatment and time by the lake.\nDeparture | A last treatment before you leave.", ['type' => 'ayurveda', 'inclusions' => $ayurInc]),
        $pack('ayurveda-14-days', 'Fourteen-day wellness stay', 13, 14, 'Rejuvenation', 'marari', $photo('marari-2'), 'Two weeks for people who want to give the treatment proper time.',
            "Personal treatment plan\nRegular doctor reviews\nQuiet beachside setting",
            "Arrival and consultation | Meet the doctor, who sets your plan.\nTwo weeks of treatment | Daily treatments, yoga and diet, reviewed as you go.\nDeparture | Closing consultation.", ['type' => 'ayurveda', 'inclusions' => $ayurInc]),
        $pack('family-reunion-tour', 'Kerala family group trip', 4, 5, 'Families', 'munnar,alleppey,fort-kochi', $photo('alleppey-3'), 'One vehicle, one plan and rooms side by side, for families travelling together.',
            "Everyone in one vehicle\nHouseboat day cruise\nPace that suits all ages",
            "Arrive in Kochi | Pickup and an evening in Fort Kochi.\nKochi to Munnar | Drive up with waterfall stops.\nMunnar | Tea gardens and the dam.\nMunnar to Alleppey | Down to the backwaters for a day cruise.\nDeparture | Drop at Kochi.", ['type' => 'group', 'featured' => 1, 'inclusions' => $groupInc, 'group_size' => '10 to 40 people', 'schedule' => 'Any date you choose']),
        $pack('college-hills-tour', 'College hills tour', 2, 3, 'Students', 'vagamon,munnar', $photo('vagamon-2'), 'Meadows, pine forest and tea country for student groups.',
            "Vagamon meadows\nCampfire evening\nMunnar viewpoints",
            "Travel to Vagamon | Meadows and the pine forest, then a campfire.\nVagamon to Munnar | Viewpoints and the tea gardens.\nReturn | A stop at the waterfalls on the way down.", ['type' => 'group', 'inclusions' => $groupInc, 'group_size' => '25 to 50 people', 'schedule' => 'Any date you choose']),
        $pack('company-retreat', 'Company offsite by the backwaters', 1, 2, 'Companies', 'kumarakom', $photo('kumarakom'), 'A meeting day and a day on the water, close to Kochi.',
            "Meeting space on request\nGroup boat cruise\nTeam dinner",
            "Arrive in Kumarakom | A working session, then a sunset cruise and dinner.\nMorning on the lake | Bird sanctuary walk, breakfast and return.", ['type' => 'group', 'inclusions' => $groupInc, 'group_size' => '15 to 60 people', 'schedule' => 'Weekdays and weekends']),
    ],
    'vehicles' => [
        ['slug' => 'sedan', 'name' => 'Sedan', 'examples' => 'Dzire, Etios or similar', 'seats' => 4, 'bags' => 2, 'best_for' => 'Couples and airport runs', 'image' => $cab('sedan'), 'features' => "Air conditioned\nDriver included"],
        ['slug' => 'mpv', 'name' => 'Innova class', 'examples' => 'Innova, Ertiga or similar', 'seats' => 6, 'bags' => 4, 'best_for' => 'Families on longer routes', 'image' => $cab('mpv'), 'features' => "Air conditioned\nRoom for luggage\nDriver included"],
        ['slug' => 'suv', 'name' => 'SUV', 'examples' => 'Fortuner, Scorpio or similar', 'seats' => 6, 'bags' => 4, 'best_for' => 'Hill roads', 'image' => $cab('suv'), 'features' => "Air conditioned\nHigh ground clearance\nDriver included"],
        ['slug' => 'tempo-traveller', 'name' => 'Tempo traveller', 'examples' => 'Force Traveller or similar', 'seats' => 12, 'bags' => 10, 'best_for' => 'Big families and small groups', 'image' => $cab('traveller'), 'features' => "Air conditioned\nPushback seats\nDriver included"],
        ['slug' => 'coach', 'name' => 'Tourist coach', 'examples' => 'Mini coach or full coach', 'seats' => 30, 'bags' => 30, 'best_for' => 'Colleges, companies and weddings', 'image' => $cab('coach'), 'features' => "Air conditioned\nMusic system\nDriver and helper"],
    ],
    'settings' => [
        ['k' => 'hero_title', 'v' => 'Kerala, planned and driven for you.'],
        ['k' => 'hero_text', 'v' => 'What do you need first? Pick one, and our team calls you to settle the details.'],
        ['k' => 'about_story', 'v' => "Kalpak Holidays plans trips in Kerala and drives you through them. Tour packages, cabs, Ayurveda stays and group tours come from one team, so you deal with one set of people from the first call to the last drop.\n\nTell us how many days you have and who is coming. We suggest a route, arrange the stay and send the car."],
        ['k' => 'about_philosophy', 'v' => 'A good trip leaves room. We would rather you see three places well than six from a car window.'],
        ['k' => 'about_mission', 'v' => 'To make travelling in Kerala simple, whether you need one airport cab or two weeks on the road.'],
        ['k' => 'about_vision', 'v' => 'To be the first call people make when they think of a holiday in Kerala.'],
        ['k' => 'about_promise', 'v' => "You speak to a person before you pay anything.\nYou know the full price before you confirm.\nYour driver knows the route."],
    ],
];

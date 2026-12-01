<?php

/*
 * The demo paper's articles. Every person, company, town and organisation in them is invented;
 * the footer of the site says so.
 *
 * hours  — how long before the seeding the article was published (so the demo always looks current)
 * photo  — the file in database/seeders/photos (credits in database/seeders/photos/credits.json)
 * status — 'draft' or 'scheduled' for the few that show the admin's workflow; published otherwise
 */

return [

    // ───────────────────────────── World ─────────────────────────────

    [
        'section' => 'world',
        'author' => 'marsh',
        'hours' => 3,
        'featured' => true,
        'trending' => true,
        'photo' => 'harbour-fishing-boats',
        'title' => 'Coastal nations agree to share fish stocks after a decade of talks',
        'summary' => 'Eleven governments signed a pact that sets catch limits by science, not by flag, and pays fishing towns to rest their grounds.',
        'highlights' => "Catch limits will be set each year by an independent panel\nTowns that rest their fishing grounds get a share of a joint fund\nThe pact starts next spring and is reviewed after five years",
        'tags' => ['Oceans', 'Fishing', 'Diplomacy'],
        'content' => <<<'HTML'
<p>Eleven coastal governments signed an agreement on Tuesday that will, for the first time, set catch limits for the shared fish stocks of the northern seas through a single independent panel of scientists rather than through national quotas negotiated each winter.</p>
<p>The pact, reached after ten years of on-and-off talks, replaces a system that negotiators on all sides described as broken. Each country set its own limits for the same migrating shoals, and the totals routinely came to more than the scientists said the sea could bear.</p>
<h2>Paying towns to rest the sea</h2>
<p>The most unusual part of the deal is a joint fund, paid into by every signatory in proportion to its catch, that compensates fishing towns when their grounds are closed to let stocks recover. "We kept asking fishermen to make sacrifices for the future and offered them nothing for the present," said Ingrid Solvang, who chaired the final round of talks. "Now there is a cheque that comes with the closure."</p>
<blockquote>We kept asking fishermen to make sacrifices for the future and offered them nothing for the present.</blockquote>
<p>Fishing associations gave the agreement a cautious welcome. Several said the real test would be whether the panel's numbers were followed in a bad year, when the pressure to fish more is strongest.</p>
<p>The agreement takes effect next spring and will be reviewed after five years. Two smaller states that took part in the talks have not yet signed but said they expected to join before the first limits are announced.</p>
HTML,
    ],

    [
        'section' => 'world',
        'author' => 'okafor',
        'hours' => 20,
        'photo' => 'night-train',
        'title' => 'The night trains are back, and this time they are full',
        'summary' => 'A revived sleeper network linking six capitals sold out its first summer. Operators now face a different problem: not enough carriages.',
        'highlights' => "Sleeper services linking six capitals sold 94% of their beds\nThe operators have ordered 40 new carriages, the first in 30 years\nTickets for August are already gone",
        'tags' => ['Rail', 'Travel', 'Climate'],
        'content' => <<<'HTML'
<p>When the operators of a revived overnight rail network linked six capital cities last year, the plan assumed it would take three summers to fill the trains. It took one.</p>
<p>Figures released this week show that 94 per cent of beds were sold between June and September, with families and business travellers making up a larger share than expected. "We planned for backpackers," said Marta Kovács, the network's commercial director. "We got grandparents."</p>
<p>The success has exposed a shortage. Most sleeper carriages in service are more than thirty years old, and the factories that built them have long since moved on to other work. The operators have ordered forty new carriages, but the first will not arrive before next year.</p>
<h2>Cheaper than flying, sometimes</h2>
<p>Price is part of the appeal: a bed in a shared compartment costs less than many short flights once luggage and transfers are counted. But passengers surveyed by the operators more often named the hours saved, arriving in a city centre at breakfast, as the reason they booked.</p>
<p>Not everyone is convinced the boom will last. Transport economists point out that the trains depend on cheap access to tracks at night, which governments could change. For now, though, the problem is a happy one. Tickets for August are already sold out.</p>
HTML,
    ],

    [
        'section' => 'world',
        'author' => 'herrera',
        'hours' => 52,
        'photo' => 'solar-farm-desert',
        'title' => 'A desert solar farm now powers a city 900 kilometres away',
        'summary' => 'A new high-voltage line carries daytime power across two borders, and stored heat keeps it flowing after sunset.',
        'highlights' => "The line carries enough power for about 1.2 million homes\nMolten-salt tanks store heat for nine hours of night-time power\nTwo more lines are planned along the same route",
        'tags' => ['Energy', 'Solar', 'Infrastructure'],
        'content' => <<<'HTML'
<p>Electricity generated in the desert began flowing this week to a coastal city 900 kilometres away, along a high-voltage line that crosses two borders and took six years to build.</p>
<p>The solar farm uses mirrors to heat salt to more than 500 degrees. The hot salt is stored in insulated tanks, so the plant can keep making power for about nine hours after sunset. Engineers say that is the feature that made the long line worth building: a plant that stopped at dusk would leave the cable idle half the time.</p>
<p>The line can carry enough power for roughly 1.2 million homes. Officials in the receiving city said it would let them close their last oil-fired power station two years early.</p>
<h2>Who gets the jobs</h2>
<p>The project has drawn criticism in the host region, where residents say most of the skilled jobs went to outside contractors. The operator has promised a training programme so that local workers run the plant within five years, and a share of its income goes to the nearest towns.</p>
<p>Two further lines are planned along the same route. Whether they are built may depend on how the first one performs in its first summer, when demand in the city is highest.</p>
HTML,
    ],

    [
        'section' => 'world',
        'author' => 'marsh',
        'hours' => 98,
        'photo' => 'old-library-reading-room',
        'title' => 'An island library lends tools, seeds and fishing rods as well as books',
        'summary' => 'With no hardware shop for 60 kilometres, islanders turned their library into a place to borrow almost anything.',
        'highlights' => "The library lends more than 1,200 items that are not books\nDrills and ladders are the most borrowed\nVisits have doubled in two years",
        'tags' => ['Libraries', 'Community'],
        'content' => <<<'HTML'
<p>The nearest hardware shop is a ferry ride and 60 kilometres away, so when the residents of a small northern island need a drill, a ladder or a sewing machine, they go to the library.</p>
<p>What began five years ago as a shelf of donated tools has grown into a catalogue of more than 1,200 items that are not books: seeds, fishing rods, a pressure washer, a telescope and, for one week each autumn, a cider press that is booked a year ahead.</p>
<p>"People thought it would be chaos," said the librarian, Agnes Holt. "It's the opposite. Things come back cleaner than they went out, because everyone knows their neighbour will use them next."</p>
<p>Visits have doubled in two years, and book loans have risen with them. Mrs Holt says people who come in for a saw often leave with a novel. Libraries on three other islands have asked for her lending rules, which fit on a single page.</p>
HTML,
    ],

    // ───────────────────────────── Business ─────────────────────────────

    [
        'section' => 'business',
        'author' => 'raman',
        'hours' => 5,
        'featured' => true,
        'photo' => 'stock-exchange-floor',
        'title' => 'Shares in small companies rise for a fifth week as borrowing costs ease',
        'summary' => 'Investors who spent two years in large, safe companies are moving back into smaller firms that depend more on cheap loans.',
        'highlights' => "The small-company index is up 11% in five weeks\nFirms with the most debt have risen the most\nAnalysts warn the rally assumes interest rates keep falling",
        'tags' => ['Markets', 'Interest rates'],
        'content' => <<<'HTML'
<p>Shares in smaller listed companies rose for a fifth consecutive week on Friday, extending a rally that has lifted the small-company index by 11 per cent since the start of the month.</p>
<p>The gains have been sharpest among firms with the most debt, which suffered most when interest rates climbed and stand to benefit most if they fall. Construction, retail and transport companies led the rise.</p>
<p>"For two years, the safe trade was to own the biggest companies and nothing else," said Lena Vogt, an investment manager. "That trade has been crowded for a long time. Some of this is simply people rebalancing."</p>
<h2>A rally built on a forecast</h2>
<p>Others are more cautious. The rally rests on an expectation that central banks will cut rates several times next year. If inflation proves stubborn and the cuts are delayed, analysts say, the companies that have risen fastest could fall just as quickly.</p>
<p>Trading volumes have also been modest, which some read as a sign that large investors have not yet committed. Ms Vogt said she was adding to small-company holdings slowly: "If I'm wrong, I'd like to be wrong gradually."</p>
HTML,
    ],

    [
        'section' => 'business',
        'author' => 'okafor',
        'hours' => 27,
        'trending' => true,
        'photo' => 'container-port-cranes',
        'title' => 'Ports run out of room as shippers order early for the holidays',
        'summary' => 'Retailers fearful of delays brought orders forward by two months. Now the containers have arrived and there is nowhere to put them.',
        'highlights' => "Container yards at the three busiest ports are 92% full\nRetailers brought holiday orders forward by up to two months\nWarehouse rents have risen by a fifth this year",
        'tags' => ['Shipping', 'Retail', 'Supply chains'],
        'content' => <<<'HTML'
<p>Container yards at the country's three busiest ports were 92 per cent full this week, port operators said, as retailers who ordered holiday stock months early found their goods arriving faster than they could take them in.</p>
<p>After two years of unreliable shipping, many importers brought their orders forward by as much as two months this year. The ships, as it turned out, ran on time.</p>
<p>"Everybody insured against the same risk, and the risk didn't happen," said Kwame Asante, who runs a freight-forwarding company. "So now we have a different problem: the boxes are here, and the warehouses are full of last season's stock."</p>
<p>Warehouse rents near the ports have risen by about a fifth this year. Some retailers are paying to leave containers on the quayside, which costs more by the day, rather than move them to inland stores that are also short of space.</p>
<p>Port operators expect the pressure to ease by mid-December, once shops start emptying their shelves. Until then, they have extended opening hours and asked hauliers to collect at night.</p>
HTML,
    ],

    [
        'section' => 'business',
        'author' => 'raman',
        'hours' => 60,
        'photo' => 'bakery-bread',
        'title' => 'The four-day week, two years on: a bakery chain counts the cost',
        'summary' => 'A 40-shop bakery chain moved its staff to four days on the same pay. Its accounts show what changed, and what did not.',
        'highlights' => "Staff turnover fell from 38% a year to 14%\nWage costs per loaf rose 6%, but training costs halved\nThe owners say they will not go back",
        'tags' => ['Work', 'Small business'],
        'content' => <<<'HTML'
<p>Two years ago, a family-owned chain of 40 bakeries moved all of its staff to a four-day week on the same pay. It was, the owners admit, partly a gamble on hiring: they could not find enough bakers.</p>
<p>The company's latest accounts, published this week, give one of the clearest pictures yet of what such a change costs a business that cannot simply make its staff work faster. Bread takes as long to rise on a Thursday as on a Monday.</p>
<h2>The numbers</h2>
<p>Wage costs for each loaf sold rose by 6 per cent, because the chain had to hire more people to cover the same opening hours. But staff turnover fell from 38 per cent a year to 14 per cent, and the money spent on recruiting and training new bakers fell by half.</p>
<p>"In the old days we were training someone new every month in every shop," said Rosa Delgado, one of the owners. "The bread was worse when they were learning. Now the same people are there all year."</p>
<p>Sales per shop are up 9 per cent over the two years, though the owners acknowledge that rising prices account for some of that. Asked whether they would go back to five days, Ms Delgado laughed. "Who would we ask to do it?"</p>
HTML,
    ],

    [
        'section' => 'business',
        'author' => 'okafor',
        'hours' => 130,
        'photo' => 'coffee-beans',
        'title' => 'Why your morning coffee could cost more next year',
        'summary' => 'A poor harvest in two growing regions has pushed wholesale prices to a ten-year high, and roasters say most of it has not reached shoppers yet.',
        'highlights' => "Wholesale coffee prices are at a ten-year high\nRoasters buy months ahead, so shop prices lag by about half a year\nSmaller cafés say they will shrink cup sizes before raising prices",
        'tags' => ['Food prices', 'Agriculture'],
        'content' => <<<'HTML'
<p>Wholesale coffee prices have reached their highest level in ten years after drought cut the harvest in two of the largest growing regions, and roasters warn that shoppers have not yet felt most of the increase.</p>
<p>Because roasters buy beans months in advance, the price of a bag on a supermarket shelf tends to trail the wholesale market by about half a year. "What you pay in the spring is decided now," said Tom Lindqvist, who runs a mid-sized roastery.</p>
<p>Growers are not necessarily the winners. Many sold their crops ahead of time at lower prices, and those who lost part of their harvest have less to sell at the new ones.</p>
<p>Independent cafés, which buy smaller amounts and have less room to bargain, are weighing their options. Several told The Daily Ledger they would rather serve a slightly smaller cup than put a higher number on the board. One said simply: "People notice the price. They don't measure the cup."</p>
HTML,
    ],

    // ───────────────────────────── Technology ─────────────────────────────

    [
        'section' => 'technology',
        'author' => 'herrera',
        'hours' => 8,
        'featured' => true,
        'trending' => true,
        'photo' => 'circuit-board',
        'title' => 'Old phones, new jobs: a start-up turns retired handsets into a data centre',
        'summary' => 'Ten thousand used phones, stripped of their screens and wired together, now handle web traffic for a regional council at a fraction of the energy.',
        'highlights' => "10,000 retired phones run as one small data centre\nIt uses about a third of the energy of new servers for the same work\nThe batteries are removed, the biggest fire risk",
        'tags' => ['Recycling', 'Data centres', 'Start-ups'],
        'content' => <<<'HTML'
<p>In a converted warehouse on the edge of town, ten thousand mobile phones sit in neat racks, screens removed, each one quietly answering web requests for the regional council's online services.</p>
<p>The phones were all headed for recycling. Phones are usually retired because their batteries fade or their screens crack, not because their processors are too slow, says Hana Ito, the engineer who founded the company behind the project. "Every one of these is more powerful than the servers we used fifteen years ago."</p>
<h2>A third of the energy</h2>
<p>Each phone is stripped of its battery, the part most likely to catch fire, and powered directly. Together, the company says, they use about a third of the electricity that new servers would need for the same work, and far less once the energy of manufacturing new machines is counted.</p>
<p>There are limits. Phones were not designed to run for years without rest, and about one in fifty fails each month. The software treats that as normal: when a phone dies, its work moves to another and a technician swaps it out.</p>
<p>The council says the arrangement has run for eight months without a noticeable outage. Ms Ito's next goal is a facility five times the size, which she hopes to fill with handsets collected from schools.</p>
HTML,
    ],

    [
        'section' => 'technology',
        'author' => 'okafor',
        'hours' => 33,
        'photo' => 'laptop-code',
        'title' => 'Passwords are on the way out at the country’s biggest banks',
        'summary' => 'Three of the largest banks will let customers log in with their phone or fingerprint alone from January, and say fraud fell sharply in trials.',
        'highlights' => "Passkeys replace passwords for online banking from January\nAccount takeovers fell 70% among customers in the trial\nCustomers can still use a password if they prefer",
        'tags' => ['Security', 'Banking'],
        'content' => <<<'HTML'
<p>Three of the country's largest banks will let customers stop using passwords from January, replacing them with "passkeys": a login tied to a phone or computer and unlocked with a fingerprint, face or PIN.</p>
<p>In a year-long trial with 200,000 customers, the banks said, attempts to take over accounts fell by 70 per cent. A passkey cannot be typed into a fake website, which defeats the most common kind of fraud, in which customers are tricked into entering their details on a copy of their bank's login page.</p>
<p>"The weak point was never the password itself," said Felix Brandt, a security researcher who advised on the trial. "It was that a human being could be persuaded to give it away. You cannot be persuaded to give away something you never see."</p>
<p>Customers who lose their phone can recover their account at a branch or through a video call. Those who prefer a password can keep one, at least for now. The banks said they would review that choice in two years.</p>
HTML,
    ],

    [
        'section' => 'technology',
        'author' => 'herrera',
        'hours' => 75,
        'photo' => 'electric-car-charging',
        'title' => 'A town that charges its buses with the leftovers from its rooftops',
        'summary' => 'Midday solar power that the grid could not take now goes into the batteries of the town’s twelve electric buses.',
        'highlights' => "Twelve buses charge on surplus solar power at midday\nThe town saves about 40% on its bus electricity bill\nThe software that schedules it is open source",
        'tags' => ['Electric vehicles', 'Solar', 'Public transport'],
        'content' => <<<'HTML'
<p>On sunny days, the rooftop solar panels in a small market town produce more power around noon than the local grid can carry away. For years, the surplus was simply switched off. Now it goes into the batteries of the town's twelve electric buses.</p>
<p>The buses run a reduced timetable in the middle of the day, so half of them can sit at the depot and charge. Software written by two engineers at the town hall watches the grid and starts charging the moment there is spare power.</p>
<p>The town says it now pays about 40 per cent less for bus electricity. Householders with panels benefit too: they are paid for power that used to go to waste.</p>
<p>The software has been published as open source, and the engineers say four other councils have asked how to adapt it. "The clever part isn't the code," said one of them, Ana Ribeiro. "It's noticing that the buses were parked at exactly the moment the sun was strongest."</p>
HTML,
    ],

    [
        'section' => 'technology',
        'author' => 'raman',
        'hours' => 0,
        'status' => 'draft',
        'photo' => 'server-room',
        'title' => 'What happens to your photos when a cloud service closes?',
        'summary' => 'Draft: a guide to getting your pictures out before a service shuts down, and how to avoid being caught out again.',
        'highlights' => "Most services give 60 to 90 days' notice\nExport tools are often slow; start early\nKeep one copy you control",
        'tags' => ['Privacy', 'Guides'],
        'content' => <<<'HTML'
<p>When a photo-storage service announces that it is closing, its customers usually get between 60 and 90 days to take their pictures elsewhere. That sounds like plenty. In practice, export tools are slow, and many people leave it to the last week.</p>
<p>This guide explains how to download everything, what to check once you have it, and how to keep one copy that does not depend on any company staying in business.</p>
<p><em>[Editor's note: add the step-by-step section and the comparison table before publishing.]</em></p>
HTML,
    ],

    // ───────────────────────────── Science ─────────────────────────────

    [
        'section' => 'science',
        'author' => 'nakamura',
        'hours' => 11,
        'featured' => true,
        'photo' => 'coral-reef',
        'title' => 'Coral grown in tanks survives its first hot summer on the reef',
        'summary' => 'Corals bred from heat-tolerant parents came through a marine heatwave that bleached most of their wild neighbours.',
        'highlights' => "82% of the tank-bred corals survived the heatwave\nFewer than a third of wild corals nearby did\nResearchers caution it buys time; it does not fix warming seas",
        'tags' => ['Oceans', 'Climate', 'Biology'],
        'content' => <<<'HTML'
<p>Corals bred in tanks from heat-tolerant parents have survived their first marine heatwave on an open reef, researchers reported this week, in one of the largest field tests of so-called assisted evolution.</p>
<p>Of the 4,000 young corals planted on the reef last year, 82 per cent were alive after water temperatures stayed above the bleaching threshold for six weeks this summer. Among wild corals of the same species nearby, fewer than a third survived.</p>
<h2>Buying time</h2>
<p>The team selected parent corals that had come through earlier heatwaves and bred them in tanks, where the young could grow without being eaten. "We are not making a new kind of coral," said Dr Sofia Marín, who led the work. "We are giving the toughest ones a head start."</p>
<blockquote>We are not making a new kind of coral. We are giving the toughest ones a head start.</blockquote>
<p>The researchers are careful about what this means. Breeding cannot keep pace with warming seas forever, and replanting a whole reef by hand is far beyond any budget. Dr Marín describes the work as buying time while emissions fall.</p>
<p>The next step is to see whether the tank-bred corals spawn naturally on the reef, which would let their heat tolerance spread without help.</p>
HTML,
    ],

    [
        'section' => 'science',
        'author' => 'nakamura',
        'hours' => 40,
        'trending' => true,
        'photo' => 'night-sky-telescope',
        'title' => 'Amateur astronomers spot a comet the survey telescopes missed',
        'summary' => 'Two friends with a backyard telescope found a faint comet that had slipped past automated sky surveys because of where it sat.',
        'highlights' => "The comet was found by two amateurs with a 30 cm telescope\nIt sat too close to the Sun for the big surveys to watch\nIt should be visible with binoculars in March",
        'tags' => ['Astronomy', 'Space'],
        'content' => <<<'HTML'
<p>Two amateur astronomers have discovered a comet that the world's automated sky surveys missed, using a 30-centimetre telescope in a garden on the edge of a small town.</p>
<p>The comet was hiding in plain sight. It sat low in the evening sky, close to the Sun, where the large survey telescopes rarely look because twilight drowns out faint objects. Amateurs, who can point their telescopes wherever they like, have long found comets in that part of the sky.</p>
<p>"We were out for twenty minutes before the clouds came in," said Jonas Berg, one of the pair, who works as a school caretaker. "We saw a smudge that wasn't on the charts and spent the next three nights making sure we weren't fooling ourselves."</p>
<p>Professional observatories have since confirmed the find. The comet is on a long orbit and is expected to brighten as it nears the Sun. If it behaves, it should be visible through binoculars in March, and the comet now carries the names of both its discoverers.</p>
HTML,
    ],

    [
        'section' => 'science',
        'author' => 'marsh',
        'hours' => 88,
        'photo' => 'honeybee-flower',
        'title' => 'Cities may be better for wild bees than farmland, a five-year count finds',
        'summary' => 'Gardens, parks and road verges supported more kinds of wild bee than the surrounding fields, though not more honeybees.',
        'highlights' => "Researchers counted 143 kinds of wild bee in the city\nThe farmland around it had 97\nUnmown verges and gardens made the biggest difference",
        'tags' => ['Nature', 'Cities', 'Insects'],
        'content' => <<<'HTML'
<p>A five-year count of wild bees has found more species in a mid-sized city than in the farmland that surrounds it, adding to evidence that gardens and road verges can be a refuge for pollinators.</p>
<p>Volunteers recorded 143 kinds of wild bee in the city's parks, gardens, cemeteries and verges, against 97 across the same area of nearby fields. The difference was largest for solitary bees, which nest in bare soil and old walls.</p>
<p>"Farmland can be a desert for a bee for most of the year," said Dr Peter Novak, the ecologist who ran the study. "One crop flowers for three weeks and then there is nothing. A street of gardens flowers from March to October."</p>
<p>The biggest single improvement came when the council stopped mowing some verges until late summer. Dr Novak said the finding was not a reason to give up on farmland, where hedges and field margins can make a large difference. "It's a reason to stop thinking of cities as the problem."</p>
HTML,
    ],

    [
        'section' => 'science',
        'author' => 'nakamura',
        'hours' => 150,
        'photo' => 'laboratory-microscope',
        'title' => 'A blood test that spots a common infection in minutes, not days',
        'summary' => 'A hand-held test developed at a university hospital could let doctors decide on antibiotics while the patient is still in the room.',
        'highlights' => "The test gives a result in about 12 minutes\nIt agreed with lab tests in 96% of cases in a trial of 1,800 patients\nIt could cut unnecessary antibiotic use",
        'tags' => ['Health', 'Medicine'],
        'content' => <<<'HTML'
<p>A hand-held blood test can tell within about twelve minutes whether a patient's infection is bacterial or viral, according to a trial at a university hospital, a question that usually takes a laboratory a day or more to answer.</p>
<p>In 1,800 patients with fever, the test agreed with standard laboratory results in 96 per cent of cases. Because antibiotics work only against bacteria, a fast answer could spare many patients medicine that will not help them.</p>
<p>"At the moment, a doctor faced with a feverish child often prescribes antibiotics just in case," said Dr Amara Nwosu, who led the trial. "This gives them a reason not to."</p>
<p>The test measures the body's own response to infection rather than looking for the germ itself. Its makers hope to have it approved for use in surgeries within two years. Larger trials, including in older patients, are under way.</p>
HTML,
    ],

    // ───────────────────────────── Sports ─────────────────────────────

    [
        'section' => 'sports',
        'author' => 'delacroix',
        'hours' => 2,
        'trending' => true,
        'photo' => 'football-stadium',
        'title' => 'Harbourton United win the cup in a final decided in the last minute',
        'summary' => 'A header from a 19-year-old substitute ended a 41-year wait for the club’s first major trophy.',
        'highlights' => "The winner came in the 90th minute from a 19-year-old substitute\nIt is the club's first major trophy in 41 years\nThe team will parade through the town on Sunday",
        'tags' => ['Football', 'Harbourton United'],
        'content' => <<<'HTML'
<p>Harbourton United won the cup for the first time in 41 years on Saturday, beating Kingsley Rovers 2–1 with a header from a teenage substitute in the final minute of normal time.</p>
<p>Leo Mensah, 19, had been on the pitch for six minutes when a corner from the left found him unmarked at the far post. He had scored once all season. "I didn't really aim," he said afterwards. "I just closed my eyes and hoped it was the right way."</p>
<p>Rovers had led at half-time through a penalty, and for long stretches of the second half United struggled to create chances. Their equaliser came from their captain, Danny Shaw, who drove in a low shot after a rebound with 15 minutes left.</p>
<blockquote>I didn't really aim. I just closed my eyes and hoped it was the right way.</blockquote>
<p>For a club that was nearly bankrupt eight years ago, the win carries a particular weight. Supporters bought a share of the club when it was in trouble, and many of them were in the stadium. The team will parade the trophy through the town on Sunday afternoon.</p>
HTML,
    ],

    [
        'section' => 'sports',
        'author' => 'delacroix',
        'hours' => 30,
        'photo' => 'marathon-runners',
        'title' => 'A 71-year-old finishes her 100th marathon, in her best time in a decade',
        'summary' => 'Margaret Ellison ran her first marathon at 48 to raise money for a hospice. She has not stopped since.',
        'highlights' => "Margaret Ellison finished in 4 hours 22 minutes\nShe ran her first marathon at 48\nShe has raised more than £60,000 for a hospice",
        'tags' => ['Running', 'Marathon'],
        'content' => <<<'HTML'
<p>Margaret Ellison crossed the finish line of the city marathon on Sunday in 4 hours and 22 minutes: her fastest time in ten years, and her hundredth marathon.</p>
<p>Mrs Ellison, 71, ran her first at the age of 48, to raise money for the hospice that had cared for her husband. "I thought I'd do one," she said. "I couldn't walk properly for a week. Then I signed up for the next one."</p>
<p>She has since run marathons in fourteen countries and raised more than £60,000 for the hospice. She trains four mornings a week with a club whose youngest member is 17, and she credits them with her improvement this year.</p>
<p>Asked whether she would now stop, she shook her head. "A hundred is just a number. I've got the next one booked for April."</p>
HTML,
    ],

    [
        'section' => 'sports',
        'author' => 'delacroix',
        'hours' => 70,
        'photo' => 'tennis-court',
        'title' => 'The national tennis centre will open its courts to schools for free',
        'summary' => 'Courts that sit empty on weekday mornings will be offered to state schools, with coaching, from the spring term.',
        'highlights' => "Free court time and coaching for state schools on weekday mornings\nAbout 8,000 pupils a year could take part\nThe scheme is paid for by tournament ticket sales",
        'tags' => ['Tennis', 'Schools'],
        'content' => <<<'HTML'
<p>The national tennis centre will open its indoor courts to state schools free of charge on weekday mornings from the spring term, with coaching included.</p>
<p>The courts are among the best in the country but sit largely empty before noon, when professional players train elsewhere. The centre estimates that about 8,000 pupils a year could take part.</p>
<p>"There are children who live two miles from here who have never held a racket," said the centre's director, Claire Dubois. "That has always seemed wrong to me."</p>
<p>The scheme will be paid for by a small share of the ticket income from the centre's two professional tournaments. Schools will be able to book from January, with priority for those that have no sports hall of their own.</p>
HTML,
    ],

    [
        'section' => 'sports',
        'author' => 'delacroix',
        'hours' => -48,
        'status' => 'scheduled',
        'photo' => 'cycling-race',
        'title' => 'Preview: the mountain stage that will decide the race',
        'summary' => 'Scheduled: four climbs, 4,800 metres of ascent and a summit finish. A look at who can win it.',
        'highlights' => "Four climbs and 4,800 metres of ascent\nThe leader's margin is just 38 seconds\nRain is forecast on the final climb",
        'tags' => ['Cycling'],
        'content' => <<<'HTML'
<p>Saturday's mountain stage packs four categorised climbs and 4,800 metres of ascent into 168 kilometres, finishing at the top of the longest climb of the race. With the overall leader just 38 seconds ahead, it is likely to decide who wins.</p>
<p>The leader has looked strong on short, steep climbs but lost time on the one long ascent so far. His closest rival is a better climber but a weaker time-triallist, which means this is his last real chance to attack.</p>
<p>Rain is forecast on the final climb, which could make the descent before it treacherous. Teams with riders near the top of the standings have been studying it on video all week.</p>
HTML,
    ],

    // ───────────────────────────── Culture ─────────────────────────────

    [
        'section' => 'culture',
        'author' => 'raman',
        'hours' => 14,
        'featured' => true,
        'photo' => 'museum-gallery',
        'title' => 'A museum hands its storerooms over to the public, one shelf at a time',
        'summary' => 'Nine in ten objects the museum owns have never been on show. Visitors can now book a tour of the shelves and choose what goes on display next.',
        'highlights' => "Only one in ten of the museum's objects has ever been on display\nVisitors vote each month for an object to bring out\nTours of the storerooms sold out within a day",
        'tags' => ['Museums', 'History', 'Art'],
        'content' => <<<'HTML'
<p>The city museum owns about 400,000 objects. Fewer than one in ten has ever been on display. Starting this month, visitors can book a guided tour of the storerooms and vote on which object should come out next.</p>
<p>The first winner, chosen from a shortlist of twelve, was a 200-year-old mechanical bird that sings when wound. It had not left its box since the 1950s. "We assumed people would pick the paintings," said the curator, Ellen Parry. "They picked the strangest thing on the list."</p>
<h2>Sold out in a day</h2>
<p>Tours of the storerooms, limited to eight people at a time because of the narrow aisles, sold out within a day of being announced. The museum has added evening slots.</p>
<p>Ms Parry says the project has also changed how staff think about the collection. "When you have to explain to a visitor why something is interesting, you discover that a lot of it is."</p>
HTML,
    ],

    [
        'section' => 'culture',
        'author' => 'marsh',
        'hours' => 45,
        'photo' => 'bookshop-interior',
        'title' => 'Independent bookshops are opening faster than they close, for the third year running',
        'summary' => 'The number of independent bookshops has risen again, helped by events, cafés and a new generation of owners.',
        'highlights' => "58 new independent bookshops opened this year; 21 closed\nMore than half of the new owners are under 40\nEvents and cafés now make up a quarter of income",
        'tags' => ['Books', 'Retail'],
        'content' => <<<'HTML'
<p>Fifty-eight independent bookshops opened this year and 21 closed, according to figures from the booksellers' association, the third year in a row that openings have outnumbered closures.</p>
<p>More than half of the new owners are under 40, and many have run their shops differently from the traditional model. Events, book clubs and cafés now account for about a quarter of an average shop's income.</p>
<p>"People can buy a book anywhere," said Hollie Grant, who opened a shop in a former bank last year. "What they come here for is the conversation about which book."</p>
<p>The association warned that rising rents in town centres remain the biggest threat, and that many shops depend on a few weeks before Christmas for most of their profit.</p>
HTML,
    ],

    [
        'section' => 'culture',
        'author' => 'okafor',
        'hours' => 110,
        'photo' => 'concert-orchestra',
        'title' => 'An orchestra that plays in car parks, laundrettes and bus stations',
        'summary' => 'A touring ensemble takes classical music to places concert-goers never go, and says the audiences are the best it has had.',
        'highlights' => "The ensemble has played 140 free concerts in unusual places\nNine in ten of its listeners had never been to a concert hall\nIts next tour visits hospital waiting rooms",
        'tags' => ['Music', 'Classical'],
        'content' => <<<'HTML'
<p>The thirty players of a touring chamber orchestra have performed in a multi-storey car park, a laundrette, a bus station and the canteen of a car factory. In three years they have given 140 free concerts, none of them in a concert hall.</p>
<p>A survey of their audiences found that nine in ten had never been to a classical concert. "People think they don't like this music," said the conductor, Mateo Ruiz. "Usually they mean they don't like the building."</p>
<p>The programmes are short, about forty minutes, and the musicians talk between pieces. Children are encouraged to sit at the front.</p>
<p>The orchestra's next tour will visit hospital waiting rooms. "Everyone in a waiting room is waiting anyway," said Mr Ruiz. "We may as well make the time pass a little better."</p>
HTML,
    ],

    [
        'section' => 'culture',
        'author' => 'raman',
        'hours' => 170,
        'photo' => 'film-cinema-seats',
        'title' => 'A village cinema reopens after 30 years, run entirely by volunteers',
        'summary' => 'The 120-seat cinema closed in the 1990s. Villagers raised the money to restore it and now take turns at the projector.',
        'highlights' => "Villagers raised £240,000 to restore the 120-seat cinema\nSixty volunteers run the box office, the bar and the projector\nThe first screening sold out in an hour",
        'tags' => ['Film', 'Community'],
        'content' => <<<'HTML'
<p>The village cinema closed in 1994, when the last owner retired and nobody wanted the building. On Friday it reopened, restored by the people who grew up going there.</p>
<p>Villagers raised £240,000 over four years through concerts, sponsored walks and a share offer that sold out in a weekend. The original seats were too far gone to save, but the plasterwork ceiling and the clock above the screen are the same ones that hung there in 1938.</p>
<p>Sixty volunteers now run the box office, the bar and the digital projector, which several of them learned to operate on a course this summer. The first screening, a classic musical chosen by vote, sold out within an hour.</p>
<p>"My first date was in row F," said one volunteer, 74-year-old Brian Coles. "I married her. We've got the same seats on Friday."</p>
HTML,
    ],
];

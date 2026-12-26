<?php
/**
 * Anglické texty vstupných stránok (inc/landing.php + landing_more.php) — rovnaké kľúče a poradie.
 */

$page = static fn(string $nav, string $title, string $desc, string $h1, string $lead, string $cta, $projects, array $sections, array $steps, array $faq, array $related): array =>
    compact('nav', 'title', 'desc', 'h1', 'lead', 'cta', 'projects', 'sections', 'steps', 'faq', 'related') + ['eyebrow' => $nav];

return [
    'tvorba-webstranok' => $page(
        'Website design',
        'Website Design & Development for Businesses | Clicki',
        'Fast, responsive websites with an SEO foundation and easy editing for businesses in Europe. Free, no-obligation quote within 6 hours.',
        'Website design that brings you enquiries',
        'We build websites that look professional, load in about a second and are ready to be found on Google. Design, development, launch and training — all with one point of contact.',
        'Get a website quote', 'web',
        [
            ['h' => 'Who we build websites for', 'p' => ['We build websites for companies, freelancers, hotels and guest houses, service providers, craftspeople, photographers and smaller online shops. They all need the same thing: a website that is more than a business card and actually helps win customers.']],
            ['h' => 'What is included', 'ul' => ['Custom design based on your brand, not a ready-made template.', 'Responsive layout for phones, tablets and desktops.', 'Fast loading and optimised images.', 'SEO basics: headings, meta data, structure, sitemap and structured data.', 'An admin area where you can change texts and photos yourself.', 'A contact form with spam protection.', 'Training, documentation and support after launch.']],
            ['h' => 'Why build your website with us', 'p' => ['We do not mass-produce websites. Every project starts with a conversation about what you expect: enquiries, sales or trust. Structure, texts and design follow from that. The result is clear, fast and easy to understand.', 'You talk to one team and one contact, so you do not have to coordinate a designer, a developer and a copywriter separately.']],
        ],
        [['Consultation', 'We find out what you need, who the website is for and what the goals are. You get a clear scope and timeline.'], ['Design and content', 'We prepare the structure, design and texts and refine them together.'], ['Development', 'We build the website, optimise its speed and test it on all devices.'], ['Launch and support', 'We publish the website, show you how to use it and stay available.']],
        [['How long does a website take?', 'A simple presentation website usually takes 2 to 4 weeks, a larger website or e-shop 4 to 8 weeks. You get a specific date with the quote.'], ['How much does a website cost?', 'It depends on the scope, number of pages and features. The tailored quote is free and without obligation; you can also describe your project in our configurator.'], ['Will I be able to edit the website myself?', 'Yes. A simple admin area and training are included. If you prefer not to deal with it, we can look after the website for you.'], ['Will my website show up on Google?', 'Every website is built with an SEO foundation. For competitive industries we recommend SEO as a separate service.']],
        ['web-na-mieru', 'tvorba-eshopov', 'seo-optimalizacia']
    ),
    'web-na-mieru' => $page(
        'Custom website',
        'Custom Website Development, No Templates | Clicki',
        'A custom website with its own design, clean code, high speed and features built exactly for your business. Stand out from competitors.',
        'A custom website that sets you apart',
        'Design, structure and features are created for you, not taken from a template used by hundreds of other companies. The result is faster, unique and exactly what you need.',
        'I want a custom website', 'web',
        [
            ['h' => 'What a custom website means', 'p' => ['We do not start from a ready-made theme. We design from scratch around your brand, lay out content the way visitors make decisions and build only the features you really need. No unnecessary add-ons, so the website is faster.']],
            ['h' => 'Custom website vs. template', 'ul' => ['**Design:** unique vs. a look many other sites share.', '**Speed:** clean code without ballast vs. heavy themes with dozens of add-ons.', '**Features:** exactly what you need vs. limits of the template and plugins.', '**Growth:** can be extended without rebuilding vs. having to replace the whole solution.', '**Security:** less third-party code means fewer vulnerabilities.']],
            ['h' => 'When a custom website pays off', 'p' => ['It pays off when you want to stand out, need a specific feature (bookings, calculators, a client area, a connection to another system) or care about speed and long-term maintenance. If you are not sure, we will tell you what makes more sense.']],
            ['h' => 'Features we can add', 'ul' => ['Booking systems and online orders.', 'Product configurators and price calculators.', 'Client areas and internal tools.', 'Connections to accounting, payment gateways and CRM.', 'Multiple languages and your own admin area.']],
        ],
        [['Brief', 'We agree on goals, features and scope. You get a list of what will be done.'], ['Design', 'We design the look around your brand and you approve it before development.'], ['Development', 'We build on clean code without unnecessary plugins.'], ['Testing and launch', 'We test speed and layout and publish the website.']],
        [['What is a custom website?', 'A website designed and programmed specifically for you, without a ready-made template.'], ['Is it more expensive than a template?', 'It can cost more at the start, but it usually pays off: it is faster, unique and does not need expensive workarounds.'], ['Can I edit it myself?', 'Yes. An admin area lets you change texts, photos and prices without a developer.'], ['Do you work with small businesses?', 'Yes. We adjust the scope to smaller companies and freelancers; you can start with the basics and add features later.']],
        ['tvorba-webstranok', 'tvorba-eshopov', 'seo-optimalizacia']
    ),
    'tvorba-eshopov' => $page(
        'E-shop development',
        'Custom E-commerce Website Development | Clicki',
        'Fast custom online shops with card payments, carriers, invoicing and SEO. No platform subscription, full control. Free quote.',
        'Online shops that are fast and sell',
        'We build custom e-shops focused on what decides a sale: speed, a simple checkout, trust and visibility on Google. No unnecessary subscription fees and full control over your shop.',
        'Get an e-shop quote', 'web',
        [
            ['h' => 'What a good e-shop needs', 'ul' => ['Clear navigation, search and product filters.', 'Checkout in a few steps, without registration.', 'Payment gateway (card, Apple Pay, Google Pay) and bank transfer.', 'Connection to carriers and pick-up points (Packeta, DPD, SPS).', 'Automatic invoices and accounting integration.', 'Product variants, discount codes and campaigns.', 'Orders, stock and customers managed in one place.']],
            ['h' => 'Speed decides the sale', 'p' => ['Every extra second of loading means fewer orders. That is why we build on clean, fast code and optimise images and database queries. A fast shop gets more orders and Google rates it better.']],
            ['h' => 'Custom e-shop or ready-made platform', 'p' => ['Ready-made platforms are quick to launch but limit design, features and SEO, and are often paid monthly. A custom shop gives you freedom: your design, your processes and no limits. We help you choose what is reasonable for your product range and plans.']],
            ['h' => 'SEO for online shops', 'p' => ['A shop without visitors does not sell. We therefore handle category structure, product descriptions, speed, product structured data and the sitemap so your products appear on Google.']],
        ],
        [['Analysis', 'We learn what you sell, to whom and how, and propose a suitable solution.'], ['Design and structure', 'We prepare a clear design and category structure made for buying.'], ['Development and integrations', 'We build the shop and connect payments, shipping and invoicing.'], ['Launch', 'We add products, test the whole ordering process and go live.']],
        [['How much does an e-shop cost?', 'It depends on the number of products, features and integrations. The quote is free and without obligation.'], ['Can it connect to invoicing and stock?', 'Yes. We can connect invoicing systems, payment gateways, carriers and stock software.'], ['How long does it take?', 'Usually 4 to 8 weeks from design approval, depending on scope.'], ['Can I add products myself?', 'Yes. The admin area is simple, training is included and products can be imported in bulk.']],
        ['tvorba-webstranok', 'web-na-mieru', 'seo-optimalizacia']
    ),
    'svadobna-fotografia' => $page(
        'Wedding photography',
        'Wedding Photographer in Slovakia & Abroad | Clicki',
        'Natural wedding photography without stiff posing: preparations, ceremony, portraits and party, delivered in an online gallery.',
        'Wedding photography that takes you back to that day',
        'The wedding day passes quickly. The photos stay. We capture it naturally, without artificial posing, so that years later you can still laugh and be moved by them.',
        'I want a wedding photographer', 'svadobna-fotografia',
        [
            ['h' => 'A photographer who does not get in the way', 'p' => ['A photographer can be the person guests notice too much. That is why we work discreetly, stay in the background and capture real emotions: parents laughing, the groom looking at the bride, tears during the vows. Portraits are taken calmly, not against the clock.']],
            ['h' => 'What wedding coverage includes', 'ul' => ['Bride and groom preparations.', 'Church or civil ceremony and congratulations.', 'Group and family photos.', 'Couple portraits and outdoor session.', 'Reception, party and evening shots.', 'Professionally edited photos in an online gallery.']],
            ['h' => 'How we work together', 'p' => ['First we get to know each other and go through your plan for the day. Together we list the important moments and people. On the day we take care of everything while you enjoy it. You receive the edited photos by the agreed date.']],
            ['h' => 'Where we photograph', 'p' => ['We cover weddings all over Slovakia and the Czech Republic, and we are happy to travel for weddings abroad.']],
        ],
        [['First contact', 'Send us the date and place. We reply with availability and an offer.'], ['Meeting', 'We go through the plan, your wishes and key moments.'], ['Wedding day', 'We photograph discreetly from preparations to the evening.'], ['Photos', 'You get the selected and edited shots in an online gallery.']],
        [['How far in advance should we book?', 'As soon as possible, ideally 6 to 12 months ahead, especially for summer Saturdays. If you have less time, ask anyway.'], ['How many photos will we get?', 'It depends on the length of the wedding, usually hundreds of edited shots. We agree on the scope in the offer.'], ['When will we receive them?', 'By the agreed date, normally within a few weeks, with previews a few days after the wedding.'], ['Do you travel?', 'Yes, throughout Slovakia and beyond. Travel costs are part of the offer.']],
        ['tvorba-webstranok', 'web-na-mieru', 'seo-optimalizacia']
    ),
    'seo-optimalizacia' => $page(
        'SEO',
        'SEO Services — Get Found on Google | Clicki',
        'Technical SEO, keywords, content and local SEO with clear reporting. We help your website rank for searches that bring customers.',
        'SEO that helps customers find you',
        'If customers cannot find you on Google, you do not exist for them. We improve the technical state, content and credibility of your website so it appears for the searches that matter.',
        'I want an SEO audit', 'web',
        [
            ['h' => 'What SEO involves', 'ul' => ['**Technical audit:** indexing, structure, speed, mobile display, errors.', '**Keywords:** what people actually search for.', '**On-page SEO:** headings, descriptions, content and internal links.', '**Content:** articles and pages that answer customer questions.', '**Local SEO:** Google Business Profile and maps.', '**Measurement:** we track rankings, traffic and enquiries.']],
            ['h' => 'Why SEO matters', 'p' => ['Most people click one of the first results. SEO is a long-term investment: unlike advertising you do not pay per click, and results last. It is the most affordable way to reach customers who are already looking for you.']],
            ['h' => 'How long it takes', 'p' => ['First changes usually show within weeks, stable results in 3 to 6 months depending on competition. We never promise a guaranteed first place — nobody can. We promise honest work, clear reports and steady growth.']],
            ['h' => 'SEO and website speed', 'p' => ['Loading speed matters for rankings and sales, so optimisation includes images, code, cache and hosting.']],
        ],
        [['Audit', 'We review the website and find technical errors and opportunities.'], ['Strategy', 'We choose keywords and a plan for your industry.'], ['Optimisation', 'We fix errors, improve content and prepare new pages.'], ['Measurement and growth', 'We track results and keep improving them.']],
        [['What is SEO?', 'Changes to a website and its content that help search engines understand it and show it to people looking for your services.'], ['When will I see results?', 'First changes within weeks, stable growth usually in 3 to 6 months.'], ['Do you guarantee the first position?', 'No. Many factors affect rankings. We promise transparent work and measurable improvement.'], ['Can you do SEO for a website you did not build?', 'Yes. We start with an audit and tell you what is worth fixing.']],
        ['tvorba-webstranok', 'tvorba-eshopov', 'web-na-mieru']
    ),
    'sprava-webu' => $page(
        'Website maintenance',
        'Website Maintenance & Care Plans | Clicki',
        'Updates, backups, security, monitoring and content changes for a fixed monthly fee. We look after your website so you do not have to.',
        'Website maintenance: we look after it for you',
        'A website is not finished at launch. It needs updates, backups, security and the occasional change of text or price. We take care of it so it always works and you have peace of mind.',
        'I want website maintenance', 'web',
        [
            ['h' => 'What maintenance includes', 'ul' => ['**Updates:** system, extensions and PHP version kept current.', '**Backups:** automatic, and checked that they can be restored.', '**Security:** protection against attacks, malware and spam.', '**Monitoring:** you hear about an outage before your customer does.', '**Content changes:** texts, prices, photos and new pages.', '**Technical support:** one contact when something does not work.']],
            ['h' => 'Why regular care matters', 'p' => ['An outdated website is one of the most common causes of hacks and outages. Repairing after a failure always costs more than regular care, because it happens under pressure and often affects revenue.']],
            ['h' => 'Which websites we maintain', 'p' => ['Company websites, e-shops, booking systems and custom solutions. We can also take over a website we did not build: we review it first and tell you what state it is in.']],
        ],
        [['Handover', 'We review your website, access and hosting and document the state.'], ['Clean-up', 'We fix obvious errors, update the system and set up backups.'], ['Regular care', 'We check updates, security and availability.'], ['Changes on request', 'Send us a request and we make the change in the agreed time.']],
        [['What is website maintenance?', 'Regular technical care: updates, backups, security, monitoring and content changes.'], ['How much does it cost?', 'A fixed monthly fee based on the size and complexity of the website; you get it in a free quote.'], ['Do you maintain websites built by others?', 'Yes. We review them first, say what needs fixing and then take over.'], ['What if the website breaks?', 'With backups and monitoring we notice quickly and restore it without losing data.']],
        ['zrychlenie-webu', 'redizajn-webu', 'tvorba-webstranok']
    ),
    'zrychlenie-webu' => $page(
        'Website speed',
        'Website Speed Optimisation Service | Clicki',
        'Speed up your website or e-shop on mobile and desktop: images, code, cache and server. Measured before and after with PageSpeed.',
        'Faster websites that sell more',
        'Every extra second means fewer customers. We optimise your website or e-shop so it loads quickly on desktop and mobile and Google rates it better.',
        'I want a faster website', 'web',
        [
            ['h' => 'Why a slow website is a problem', 'p' => ['Most visitors leave if a page does not load within a few seconds. A slow website costs you customers, orders and the advertising you spend on it. Speed is also one of the ranking factors Google uses.']],
            ['h' => 'What we do', 'ul' => ['Compress and convert images to modern formats (WebP).', 'Remove unnecessary plugins, scripts and fonts.', 'Optimise code, styles and loading.', 'Set up caching and compression on the server.', 'Improve the database and server response.', 'Recommend better hosting if it is the bottleneck.']],
            ['h' => 'Measurable results', 'p' => ['We measure speed before and after with tools such as Google PageSpeed Insights. You get a clear overview of what changed and what is worth doing next.']],
        ],
        [['Measurement', 'We measure the current speed and find the biggest bottlenecks.'], ['Optimisation', 'We remove ballast and tune images, code and settings.'], ['Testing', 'We check that everything works and the website is faster.'], ['Report', 'You get a before/after comparison and recommendations.']],
        [['How fast should a website load?', 'Ideally within two to three seconds on mobile. The faster the better.'], ['Can you speed up WordPress or an e-shop?', 'Yes. There is usually a lot to gain from images, plugins, cache and hosting.'], ['Does speed help SEO?', 'Yes. It is a ranking factor and it reduces the number of visitors who leave.'], ['What does it cost?', 'It depends on the state of the website. We measure first and give you the price in advance.']],
        ['seo-optimalizacia', 'sprava-webu', 'tvorba-eshopov']
    ),
    'redizajn-webu' => $page(
        'Website redesign',
        'Website Redesign Without Losing Rankings | Clicki',
        'A modern, fast and clear redesign of your website or e-shop with redirects that protect your Google rankings.',
        'Website redesign: a new look that performs better',
        'An old website looks untrustworthy and drives customers away. We rebuild it to be modern, fast and clear, without losing your positions on Google.',
        'I want a redesign', 'web',
        [
            ['h' => 'When it is time for a redesign', 'ul' => ['The website looks dated or does not match your brand.', 'It is hard to use on a phone or it is slow.', 'It gets visitors but no enquiries.', 'Every change is a problem.', 'Your company has changed: new services, focus or branding.']],
            ['h' => 'How we redesign', 'p' => ['First we review the current website: what works, what does not and where you lose customers. We keep what brings traffic and rebuild the rest. We set up redirects so you keep your Google positions.']],
            ['h' => 'What you get', 'ul' => ['A modern design in line with your brand.', 'A fast website optimised for mobile.', 'A structure that leads visitors to action.', 'An SEO foundation and preserved rankings.', 'A simple admin area and training.']],
        ],
        [['Analysis', 'We review the current website, traffic and goals.'], ['Design', 'We prepare the new design and structure.'], ['Build', 'We build the new website and move the content.'], ['Launch', 'We set up redirects, test and publish.']],
        [['Will I lose Google rankings?', 'Not if the move is done properly: we keep addresses or redirect them.'], ['Can I keep my texts and photos?', 'Yes. We reuse what is good and add what is missing.'], ['How long does it take?', 'Usually 3 to 6 weeks.'], ['Do you redesign e-shops?', 'Yes, including products, categories and checkout.']],
        ['tvorba-webstranok', 'web-na-mieru', 'zrychlenie-webu']
    ),
    'tvorba-webovych-aplikacii' => $page(
        'Web applications',
        'Custom Web Application Development | Clicki',
        'Booking systems, client portals, internal tools and calculators built around your processes. Secure, fast and ready to grow.',
        'Web applications built around your processes',
        'When off-the-shelf software is not enough, we design and build a custom web application: bookings, a client area, an internal system or a calculator that saves time and replaces spreadsheets.',
        'I want a web application', 'web',
        [
            ['h' => 'What we can build', 'ul' => ['Booking and ordering systems.', 'Client areas and customer portals.', 'Internal tools, records and admin systems.', 'Price and product calculators and configurators.', 'Connections to accounting, payments and other systems.']],
            ['h' => 'Why a custom application', 'p' => ['Ready-made software forces you to adapt to it. A custom application adapts to the way you work, has no useless features and grows with you. It automates repetitive tasks, reduces errors and saves hours.']],
            ['h' => 'How it goes', 'p' => ['We start by talking about the problem you are solving. We propose the scope, a prototype and stages, so you see results early and can check them. The application is secure, fast and ready to grow.']],
        ],
        [['Brief', 'We clarify the problem, users and required features.'], ['Design', 'We prepare a prototype and split the work into stages.'], ['Development', 'We build the application and show progress.'], ['Deployment', 'We test, deploy and train users.']],
        [['How much does it cost?', 'It depends on scope and features. After the first call you get an estimate and proposed stages.'], ['Can it be extended later?', 'Yes. We design it so new features can be added.'], ['Is it secure?', 'Yes. We take care of security, backups and proper handling of personal data.'], ['Can it connect to our systems?', 'We can connect accounting, payment gateways and other services through available interfaces.']],
        ['web-na-mieru', 'tvorba-eshopov', 'sprava-webu']
    ),
    'socialne-siete' => $page(
        'Social media management',
        'Social Media Management for Businesses | Clicki',
        'Content plan, graphics, photos, copy and regular publishing on Instagram and Facebook in one consistent style.',
        'Social media that brings customers',
        'We look after your Instagram and Facebook from plan to publishing: graphics, photos, texts and consistency. You run the business, we make sure people see and remember you.',
        'I want social media management', 'socialne-siete',
        [
            ['h' => 'What management includes', 'ul' => ['A monthly content plan based on your goals.', 'Graphics, photos and short videos in one style.', 'Texts and hashtags that fit your brand.', 'Regular publishing and community replies.', 'A clear report on results.']],
            ['h' => 'Who social media suits', 'p' => ['It works best for businesses with something to show: services with visible results, products, food, beauty, accommodation or crafts. We help you pick the network that pays off, so you do not have to be everywhere.']],
            ['h' => 'One consistent style', 'p' => ['Because we also do websites, graphics and photography, your brand looks the same on your website and in your posts.']],
        ],
        [['Strategy', 'We define the goal, audience and networks.'], ['Plan', 'We prepare a content calendar and visual style.'], ['Production', 'We create graphics, photos and texts.'], ['Publishing', 'We publish and track results.']],
        [['How many posts a month?', '8 to 12 good posts is a solid base for a small business. Consistency matters more than numbers.'], ['Do you make photos and videos?', 'Yes, so the content is original and consistent.'], ['Instagram and Facebook?', 'Yes, both. We recommend which one is worth more for you.'], ['Can it be combined with ads?', 'Yes. Posts can serve as the basis for paid promotion where it makes sense.']],
        ['graficky-dizajn', 'portretna-fotografia', 'tvorba-webstranok']
    ),
    'graficky-dizajn' => $page(
        'Graphic design',
        'Logo Design & Visual Identity | Clicki',
        'Logo, brand identity, business cards, flyers and social media graphics that look consistent everywhere.',
        'Logo and graphic design that sets you apart',
        'We design your logo, visual identity and all the graphics you need, from a business card to social media content. Your brand looks professional wherever customers meet it.',
        'I want graphic design', 'grafika',
        [
            ['h' => 'What we design', 'ul' => ['Logo and its variants (colour, black and white, avatar).', 'Visual identity: colours, fonts, graphic elements.', 'Brand guidelines.', 'Business cards, flyers, posters and presentations.', 'Graphics for web and social media.']],
            ['h' => 'Why consistency matters', 'p' => ['When customers see you on the web, on a business card and on social media and you always look the same, trust grows. Good identity is simple, readable at small sizes and works without colour.']],
            ['h' => 'How we work on a logo', 'p' => ['We start by asking what the brand should express and for whom. We prepare concepts, refine them together and hand over files for print and web. The logo is yours to use without limits.']],
        ],
        [['Brief', 'We learn who you are, who you speak to and what the design should say.'], ['Concepts', 'We prepare concepts and choose a direction.'], ['Refinement', 'We refine the design together.'], ['Delivery', 'You get all files and a usage manual.']],
        [['How long does a logo take?', 'Usually 1 to 3 weeks depending on scope and revisions.'], ['Which formats will I get?', 'Vector and raster files for print and web, in colour and monochrome.'], ['Can you design a full identity?', 'Yes, including colours, fonts and brand guidelines.'], ['Will it match my website?', 'Yes. We also build websites, so they fit together.']],
        ['tvorba-webstranok', 'socialne-siete', 'portretna-fotografia']
    ),
    'portretna-fotografia' => $page(
        'Portrait photography',
        'Portrait & Business Headshot Photographer | Clicki',
        'Personal and corporate portraits in studio or outdoors, in a relaxed atmosphere. Photos for your website, LinkedIn and social media.',
        'Portraits in which you recognise yourself',
        'A good portrait is more than a nice photo. It shows who you are. We take personal and business portraits in the studio and outdoors, calmly, so that you feel natural.',
        'I want a portrait session', 'portretna-fotografia',
        [
            ['h' => 'Who portraits are for', 'ul' => ['Business headshots for websites and LinkedIn.', 'Personal portraits and social media photos.', 'Portraits for artists, creators and entrepreneurs.', 'Photos for a CV, presentation or publication.']],
            ['h' => 'How a session goes', 'p' => ['First we agree what the photos are for and in what style. During the session we guide you, so you do not need to be a model. At the end we choose the best shots and edit them.']],
            ['h' => 'Studio or outdoors', 'p' => ['In the studio we control light and background. Outdoors the shots are more natural and relaxed. We choose according to purpose and your style.']],
        ],
        [['Agreement', 'We go through the purpose, style and place.'], ['Preparation', 'We advise on clothing and preparation.'], ['Session', 'We photograph calmly, without pressure.'], ['Selection and editing', 'We pick the best shots and edit them.']],
        [['How should I prepare?', 'Wear something you feel good in, without loud patterns.'], ['How long does it take?', 'Usually 45 to 90 minutes.'], ['When do I get the photos?', 'By the agreed date, normally within a few days.'], ['Do you photograph teams?', 'Yes, we can arrange a session for the whole team or management.']],
        ['svadobna-fotografia', 'rodinna-fotografia', 'socialne-siete']
    ),
    'rodinna-fotografia' => $page(
        'Family photography',
        'Family Photography — Natural Family Sessions | Clicki',
        'Relaxed family photo sessions outdoors, in town or at home, without stiff posing. Online gallery with high-resolution photos.',
        'Family sessions full of real emotions',
        'Children grow fast and memories fade. We capture your family naturally, without stress or artificial posing, so the photos show who you really are.',
        'I want a family session', 'rodinna-fotografia',
        [
            ['h' => 'A session where children do not get bored', 'p' => ['Photographing children is about patience and play. We let them run, laugh and explore, and the shots happen in between. A calm atmosphere matters for parents too.']],
            ['h' => 'Good moments for a family session', 'ul' => ['Birth and the first months.', 'Birthdays and milestones.', 'The seasons: spring, summer, autumn, winter.', 'Family gatherings and celebrations.', 'A gift for grandparents or loved ones.']],
            ['h' => 'Where we photograph', 'p' => ['Outdoors, in nature, in town or at home. We choose the place together.']],
        ],
        [['Agreement', 'We go through the number of people, place and your ideas.'], ['Session', 'We photograph at the children’s pace.'], ['Selection', 'We choose the best shots.'], ['Delivery', 'You get the edited photos in an online gallery.']],
        [['How long does it take?', 'Usually 60 to 90 minutes with breaks for children.'], ['What if the children do not want to be photographed?', 'No problem. We follow their pace and capture them at play.'], ['When is the best light?', 'Morning and late afternoon; we pick the time by season.'], ['Will we get photos for print?', 'Yes, in high resolution for print and digital use.']],
        ['portretna-fotografia', 'svadobna-fotografia', 'socialne-siete']
    ),
];

/* ============================================================
   GROTTA RESORT — EXPERIENCE CATALOGUE (single source of truth)
   Used by experiences.html to render the experience cards and the
   "Plan Your Experiences" selector, and structured so that a future
   Grotta AI Experience Concierge can read it unchanged.

   RULES
   - Prices are the management-approved prices already published on
     the page. Do not edit a price here without management approval.
   - A field set to null means "not published / not confirmed". Never
     guess a value to fill a gap. Open questions are in `issues`
     (see docs/experiences-phase1-audit.md, section "Clarification register").
   - Currency is USD ("$"), as shown on the live page.

   FIELD GUIDE
   id            unique, stable, kebab-case
   name          public name
   scope         'resort' | 'beyond'
   media         key of GROTTA_MEDIA (photo), or null when no suitable photo exists
   highlights    short factual bullets already published on the page
   location      where it happens, or null when not confirmed (never guessed)
   category      key of GROTTA_CATEGORIES
   status        'operating' | 'coming-soon'
   price.type    'included'  free for in-house guests
                 'fixed'     a single published price
                 'from'      published "from" price
                 'plus'      published price with "+" (open-ended)
                 'a-la-carte' priced per item ordered
                 'on-request' no published price; quoted by the team
                 'by-arrangement' no price; arranged with the team
                 'none'      coming soon, no price
   price.amount  number in USD or null (used only for the indicative total)
   price.display text shown to guests
   priceBasis    stated basis ('per session', 'per person') or null if
                 not confirmed
   duration      text shown, or null
   inclusion     'unconfirmed'   price/inclusion contradictory on the old page; not shown as a price
                 'in-house'      included free for in-house guests
                 'select-rooms'  included with select room types only
                 'paid'          paid experience (price published)
                 'on-request'    no published price
                 'a-la-carte'    pay for what you order
   booking       'open'            no advance arrangement stated
                 'on-request'      request, team confirms
                 'by-arrangement'  advance arrangement needed
                 'coming-soon'
   conditions    important conditions, as stated on the page
   journeys      featured journeys whose published description or
                 inclusions mention this experience (NOT a guarantee
                 that it is included in the journey price)
   planner       true if it can be selected in the inquiry planner (never true for
                 coming-soon or unconfirmed records)
   issues        ids of open questions in the clarification register
   ============================================================ */

/* Photography. Derivatives (WebP, never upscaled) live in images/experiences/; originals are untouched.
   alt text describes only what is visible. check:true marks files that are not camera-named
   (generic or PNG names): Grotta should confirm they are real photographs of the place/activity.
   gorillas.jpg looks computer-generated, so it is NOT used (kept in the dictionary only). No suitable photo exists yet for: Gorilla Trekking, Virunga Experience, Infra-red Sauna, Gym, Golden Monkey Trek, Sunset Trails,
   Photography Walks, Sawa / Sooko / Ikirenge Experiences, Heritage Welcome, Agati, Ubute,
   Agapira, Bike Rental, Cultural-venue and E-Bike action shots. See docs/experiences-phase3-design.md. */
window.GROTTA_MEDIA = {
  'hero-trail': {alt:'Hikers on a hillside trail above a lake in Northern Rwanda', focus:'50% 45%', w:2000, h:1126, files:[['hero-trail-2000.webp',2000],['hero-trail-1000.webp',1000]]},
  'hiking': {alt:'Two hikers on a narrow grassy trail', focus:'50% 50%', w:900, h:1599, files:[['hiking-900.webp',900],['hiking-450.webp',450]]},
  'kayak': {alt:'Guests wearing life jackets during an outing on the water', focus:'50% 35%', w:1000, h:939, files:[['kayak-1000.webp',1000],['kayak-500.webp',500]], check:true},
  'community': {alt:'Visitors and local hosts standing among banana plants, with water behind them', focus:'50% 50%', w:1600, h:901, files:[['community-1600.webp',1600],['community-800.webp',800]]},
  'dance': {alt:'Traditional dancers with raised arms on a lakeshore, a volcano behind them', focus:'50% 50%', w:1600, h:901, files:[['dance-1600.webp',1600],['dance-800.webp',800]]},
  'cave': {alt:'A lit path inside a volcanic cave', focus:'50% 50%', w:1600, h:1067, files:[['cave-1600.webp',1600],['cave-800.webp',800]]},
  'pool-night': {alt:'The resort pool glowing blue at night', focus:'50% 50%', w:1600, h:1067, files:[['pool-night-1600.webp',1600],['pool-night-800.webp',800]]},
  'pool-day': {alt:'The resort pool by day, with a rock feature and red torch lilies', focus:'50% 50%', w:1600, h:1067, files:[['pool-day-1600.webp',1600],['pool-day-800.webp',800]]},
  'aqua': {alt:'Guests together in the resort pool', focus:'50% 50%', w:1000, h:667, files:[['aqua-1000.webp',1000],['aqua-500.webp',500]]},
  'sport': {alt:'A player on the resort court', focus:'50% 50%', w:1600, h:1067, files:[['sport-1600.webp',1600],['sport-800.webp',800]]},
  'cooking': {alt:'A chef cooking over a high flame', focus:'50% 40%', w:900, h:1350, files:[['cooking-900.webp',900],['cooking-450.webp',450]]},
  'cafe': {alt:'Guests seated at the stone-walled entrance of the Cave Café', focus:'50% 50%', w:900, h:1350, files:[['cafe-900.webp',900],['cafe-450.webp',450]]},
  'bonfire': {alt:'A bonfire burning in the dark at the resort', focus:'50% 60%', w:1600, h:1067, files:[['bonfire-1600.webp',1600],['bonfire-800.webp',800]]},
  'farm': {alt:'A brown cow on green pasture at the resort farm', focus:'50% 50%', w:900, h:1350, files:[['farm-900.webp',900],['farm-450.webp',450]]},
  'gardens': {alt:'A stone path winding through the resort gardens', focus:'50% 50%', w:1000, h:667, files:[['gardens-1000.webp',1000],['gardens-500.webp',500]]},
  'spa-cave': {alt:'The mouth of the volcanic cave', focus:'50% 50%', w:1000, h:667, files:[['spa-cave-1000.webp',1000],['spa-cave-500.webp',500]]},
  'bbq': {alt:'Food cooking over an open fire', focus:'50% 50%', w:736, h:1313, files:[['bbq-736.webp',736]], check:true},
  'paint': {alt:'A canvas on an easel beside a cocktail', focus:'50% 50%', w:736, h:1308, files:[['paint-736.webp',736]], check:true},
  'movie': {alt:'A lit screen in a dark private cinema room', focus:'50% 40%', w:900, h:1125, files:[['movie-900.webp',900],['movie-450.webp',450]], check:true},
  'massage': {alt:'A hand beneath a stream of warm oil', focus:'50% 50%', w:941, h:1672, files:[['massage-941.webp',941],['massage-500.webp',500]], check:true},
  'igisoro': {alt:'A hand placing a piece on a carved wooden game board', focus:'50% 50%', w:1000, h:807, files:[['igisoro-1000.webp',1000],['igisoro-500.webp',500]], check:true},
  'ikibariko': {alt:'A person stepping along a pattern drawn in sand', focus:'50% 50%', w:1000, h:667, files:[['ikibariko-1000.webp',1000],['ikibariko-500.webp',500]], check:true},
  'bigogwe': {alt:'Small cups of coffee lined up for tasting', focus:'50% 50%', w:1000, h:1000, files:[['bigogwe-1000.webp',1000],['bigogwe-500.webp',500]], check:true},
  'beer': {alt:'A hand holding bananas on banana leaves', focus:'50% 50%', w:736, h:1105, files:[['beer-736.webp',736]], check:true},
  'chocolate': {alt:'Dried beans heaped in a sack', focus:'50% 50%', w:640, h:944, files:[['chocolate-640.webp',640]], check:true},
  'fishing': {alt:'A fishing rod and reel', focus:'50% 50%', w:736, h:1308, files:[['fishing-736.webp',736]], check:true},
  'bike': {alt:'A cyclist on a quiet road at dusk', focus:'50% 60%', w:1200, h:1500, files:[['bike-1200.webp',1200],['bike-600.webp',600]], check:true},
  'riding': {alt:'Cyclists on a road with a volcano rising behind', focus:'50% 50%', w:1000, h:790, files:[['riding-1000.webp',1000],['riding-500.webp',500]], check:true},
  'gorilla': {alt:'A gorilla among dense green forest', focus:'50% 50%', w:736, h:943, files:[['gorilla-736.webp',736]], check:true},
  'highlands': {alt:'The resort with the Virunga volcanoes rising behind it under cloud', focus:'50% 50%', w:1600, h:893, files:[['highlands-1600.webp',1600],['highlands-800.webp',800]], check:true},
  'scenicwalk': {alt:'Walkers following a rocky path through green vegetation', focus:'50% 50%', w:1600, h:1067, files:[['scenicwalk-1600.webp',1600],['scenicwalk-800.webp',800]], check:true},
  'j-wellness': {alt:'A guest in a sun hat reading beside the pool', focus:'50% 40%', w:900, h:1096, files:[['j-wellness-900.webp',900],['j-wellness-450.webp',450]], check:true},
  'j-romance': {alt:'A couple in robes in a Grotta room that opens onto the garden', focus:'50% 50%', w:900, h:938, files:[['j-romance-900.webp',900],['j-romance-450.webp',450]], check:true},
  'j-family': {alt:'Women and a child relaxing on the resort lawn', focus:'50% 50%', w:1600, h:1067, files:[['j-family-1600.webp',1600],['j-family-800.webp',800]]},
  'j-ultimate': {alt:'The resort and its pool lit up at night', focus:'50% 50%', w:1600, h:1067, files:[['j-ultimate-1600.webp',1600],['j-ultimate-800.webp',800]]},
  'close-night': {alt:'The resort pool and buildings glowing at dusk', focus:'50% 50%', w:1600, h:1067, files:[['close-night-1600.webp',1600],['close-night-800.webp',800]]}
};

window.GROTTA_CATEGORIES = [
  // At Grotta Resort
  {key:'signature',  scope:'resort', title:'Signature',                 sub:'Underground, at the resort.'},
  {key:'wellness',   scope:'resort', title:'Wellness & Fitness',        sub:'Restore, rebalance, and breathe.', anchor:'sec-wellness'},
  {key:'sport',      scope:'resort', title:'Sport & Traditional Games', sub:'Movement and play.'},
  {key:'dining',     scope:'resort', title:'Dining & Evenings',         sub:'Taste the highlands. Gather after dark.'},
  {key:'farm',       scope:'resort', title:'Farm, Gardens & Heritage',  sub:'Simple, grounded, and close to home.'},
  {key:'soon',       scope:'resort', title:'Coming Soon',               sub:'Not yet open. Not available to book.'},
  // Beyond Grotta Resort
  {key:'wildlife',   scope:'beyond', title:'Wildlife & Volcanoes',      sub:'Gorillas, golden monkeys, and the Virunga range.'},
  {key:'adventure',  scope:'beyond', title:'Active & Outdoors',         sub:'Move through the landscape.'},
  {key:'culture',    scope:'beyond', title:'Culture & People',          sub:'Rwanda as it is lived.'},
  {key:'taste',      scope:'beyond', title:'Taste of Rwanda',           sub:'Flavours rooted in the highlands.'},
  {key:'group',      scope:'beyond', title:'Group Experiences',         sub:'Shared discoveries.'}
];

/* Featured journeys (label, desc and price line are the approved commercial copy: do not edit without management approval;
   permit:true = shows the published "gorilla permit not included" note): names, durations and prices are the approved
   commercial packages and are shown on the page unchanged.
   `inclusions` repeats the inclusion lines published on each journey card and records
   whether the catalogue has a matching experience. 'not-in-catalogue' / 'partly-catalogued'
   items are questions for management (Q-PACKAGE-ITEMS), not catalogue gaps to be filled by guesswork. */
window.GROTTA_JOURNEYS = {
  'wellness-escape':   {label:'At Grotta Resort', media:'j-wellness', desc:'Sauna at dawn. Pool in the morning stillness. Yoga in the mist. Slow meals designed around nourishment. A recalibration disguised as a holiday.', name:'The Wellness Escape',  short:'Wellness Escape',  nights:'2–4 nights', price:'From $210 per night',
    inclusions:[
      {text:'Infra-red sauna + outdoor jacuzzi', kind:'catalogued', experiences:['infrared-sauna','pool-jacuzzi']},
      {text:'Guided yoga & meditation', kind:'not-in-catalogue', experiences:[]},
      {text:'King or Deluxe Room', kind:'accommodation'}]},
  'wildlife-explorer': {label:'Beyond Grotta Resort', media:'highlands', permit:true, desc:'Gorilla trekking at dawn. Golden monkey encounters. Cave exploration. E-bike trails. Recovery at Grotta Resort each evening.', name:'The Wildlife Explorer',short:'Wildlife Explorer',nights:'3–5 nights', price:'From $325 per night', note:'Gorilla trekking permit not included',
    inclusions:[
      {text:'Gorilla trek + permit assistance', kind:'catalogued', experiences:['gorilla-trekking']},
      {text:'Cave exploration + E-bike', kind:'catalogued', experiences:['cave-exploration','ebike-tour']},
      {text:'Deluxe or Executive Room', kind:'accommodation'}]},
  'romance-journey':   {label:'For Two', media:'j-romance', desc:'Private firelit evenings. Cave dinner. Jacuzzi under open sky. Sunrise on the volcano. Everything for two people to be entirely present.', name:'The Romance Journey',  short:'Romance Journey',  nights:'2–4 nights', price:'From $260 per couple/night',
    inclusions:[
      {text:'Private cave dinner', kind:'not-in-catalogue', experiences:[]},
      {text:'Rooftop stargazing + jacuzzi', kind:'not-in-catalogue', experiences:[]},
      {text:'King Volcano or Pool View', kind:'accommodation'}]},
  'family-discovery':  {label:'For Families', media:'j-family', desc:'Farm mornings. Garden walks. Cinema nights. Cave exploration. Something for everyone — all in one highland world.', name:'The Family Discovery', short:'Family Discovery', nights:'3–5 nights', price:'From $176 per night',
    inclusions:[
      {text:'Farm experience + cave exploration', kind:'catalogued', experiences:['farm-experience','cave-exploration']},
      {text:'Movie room + game room', kind:'partly-catalogued', experiences:['movie-room']},
      {text:'Family or Deluxe Room', kind:'accommodation'}]},
  'adventure-journey': {label:'Active', media:'hiking', desc:'Volcano sunrise hikes. E-bike trails. Kayaking. Sunset cliffside moments. The landscape moved through, not just looked at.', name:'The Adventure Journey',short:'Adventure Journey',nights:'3–5 nights', price:'From $176 per night',
    inclusions:[
      {text:'Volcano hiking + E-bike tours', kind:'catalogued', experiences:['volcano-hiking','ebike-tour']},
      {text:'Kayaking + sunset trails', kind:'catalogued', experiences:['kayaking','sunset-trails']},
      {text:'King or Deluxe Room', kind:'accommodation'}]},
  'ultimate-rwanda':   {label:'The Complete Experience', media:'j-ultimate', permit:true, desc:'Everything. Gorillas. Volcanoes. Culture. Wellness. Cuisine. Fire. Rwanda as a complete world, curated from your highland basecamp.', name:'The Ultimate Rwanda',  short:'Ultimate Rwanda',  nights:'5–7 nights', price:'From $325, custom quote', note:'Gorilla trekking permit not included',
    inclusions:[
      {text:'Gorilla trek + cultural immersion', kind:'partly-catalogued', experiences:['gorilla-trekking']},
      {text:'Full wellness programme', kind:'not-in-catalogue', experiences:[]},
      {text:'Executive Room', kind:'accommodation'}]}
};

window.GROTTA_EXPERIENCES = [

/* ───────────── AT GROTTA RESORT ───────────── */
{ id:'cave-exploration', name:'Cave Exploration', scope:'resort', location:'Grotta Resort', media:'cave', highlights:['Expert guide included','Headlamps & safety equipment provided','Photography opportunities throughout'], category:'signature', status:'operating', feature:'spread', tag:'Underground World',
  description:'A guided walk through the volcanic cave chambers at the resort: rock shaped over millennia, cool air, low light and a very particular quiet.',
  price:{type:'on-request', amount:null, currency:'USD', display:'On request'}, priceBasis:null, duration:'1–2 hours',
  inclusion:'on-request', booking:'on-request',
  conditions:['For in-house guests, subject to safety, availability and management approval.'],
  journeys:['wildlife-explorer','family-discovery'], planner:true, issues:['Q-CAVE-PRICE','Q-CAVE-PKG'] },

{ id:'pool-jacuzzi', name:'Pool & Outdoor Jacuzzi', scope:'resort', location:'Grotta Resort', media:'pool-night', highlights:['Open daily','Outdoor jacuzzi with volcano views','Towels & refreshments provided'], category:'wellness', status:'operating', feature:'spread', tag:'Water & Stillness',
  description:'A pool and an outdoor jacuzzi facing the volcanic landscape. Steam rises against the cool highland air; towels and refreshments are provided.',
  price:{type:'included', amount:0, currency:'USD', display:'Included'}, priceBasis:null, duration:'All day',
  inclusion:'in-house', booking:'open', conditions:[], journeys:['wellness-escape'], planner:true, issues:['Q-INHOUSE-WORDING'] },

{ id:'infrared-sauna', name:'Infra-red Sauna', scope:'resort', location:'Grotta Resort', media:null, highlights:['Private sessions bookable','Infra-red heat therapy'], category:'wellness', status:'operating', feature:'card', tag:'Heat & Stillness', sym:'◇',
  description:'Gentle infra-red heat in a quiet space at altitude. Private sessions are available for guests who want an hour to themselves.',
  price:{type:'from', amount:25, currency:'USD', display:'From $25'}, priceBasis:'per session', duration:'Per session',
  inclusion:'paid', booking:'on-request', conditions:['Private sessions bookable.'],
  journeys:['wellness-escape'], planner:true, issues:['Q-SAUNA-DURATION'] },

{ id:'gym', name:'Gym & Training', scope:'resort', location:'Grotta Resort', media:null, highlights:['Modern equipment','Panoramic volcano views','Open daily'], category:'wellness', status:'operating', feature:'spread', tag:'Movement',
  description:'A well-equipped gym with large windows toward the volcano peaks, open daily.',
  price:{type:'included', amount:0, currency:'USD', display:'Included'}, priceBasis:null, duration:'Open daily',
  inclusion:'in-house', booking:'open', conditions:[], journeys:[], planner:true, issues:['Q-INHOUSE-WORDING'] },

{ id:'massage', name:'Massage', scope:'resort', location:'Grotta Resort', media:'massage', highlights:[], category:'wellness', status:'operating', feature:'card', tag:'Body Treatment',
  img:'images/experiences/o-massage.webp', alt:'Massage treatment at Grotta Resort',
  description:'A one-hour massage with warm oil, given in a quiet highland setting. Treatments are arranged on request.',
  price:{type:'from', amount:30, currency:'USD', display:'From $30'}, priceBasis:null, duration:'60 min',
  inclusion:'paid', booking:'on-request', conditions:[], journeys:[], planner:true, issues:['Q-PRICE-BASIS'] },

{ id:'aqua-aerobics', name:'Aqua Aerobics', scope:'resort', location:'Grotta Resort', media:'aqua', highlights:[], category:'wellness', status:'operating', feature:'card', tag:'Movement & Water',
  img:'images/experiences/o-olympic.webp', alt:'Aqua aerobics in the pool',
  description:'A guided, low-impact workout in the pool, held in the morning.',
  price:{type:'from', amount:4, currency:'USD', display:'From $4'}, priceBasis:null, duration:'45 min · Morning',
  inclusion:'paid', booking:'open', conditions:[], journeys:[], planner:true, issues:['Q-PRICE-BASIS'] },

{ id:'sport-active', name:'Sport & Active', scope:'resort', location:'Grotta Resort', media:'sport', highlights:['Pickleball court, equipment provided','Pétanque, equipment provided','Mini football pitch, private bookings available','Light fitness activities for all levels'], category:'sport', status:'operating', feature:'spread', tag:'Sport & Active',
  description:'Pickleball, pétanque, a mini football pitch and light fitness activities, set in the resort grounds.',
  price:{type:'from', amount:15, currency:'USD', display:'From $15'}, priceBasis:'per session, equipment included', duration:'Per session',
  inclusion:'paid', booking:'open', conditions:[],
  journeys:[], planner:true, issues:['Q-PETANQUE'] },

/* UNCONFIRMED. The earlier planner listed Pétanque as "Included" while the Sport & Active
   card lists it under "From $15 per session". Neither claim is shown as a separate Pétanque
   price: it is not selectable on its own and stays described inside Sport & Active until
   management answers Q-PETANQUE. No amount is assumed. */
{ id:'petanque', name:'Pétanque', scope:'resort', location:'Grotta Resort', media:null, highlights:[], category:'sport', status:'operating', feature:'planner-only',
  description:'The classic French game, played under the trees. Equipment provided.',
  price:{type:'none', amount:null, currency:'USD', display:'To be confirmed'}, priceBasis:null, duration:null,
  inclusion:'unconfirmed', booking:'open', conditions:[], journeys:[], planner:false, issues:['Q-PETANQUE'] },

{ id:'garden-bbq', name:'Garden BBQ', scope:'resort', location:'Grotta Resort', media:'bbq', highlights:[], category:'dining', status:'operating', feature:'card', tag:'Open-Fire Dining',
  img:'images/experiences/o-bbq.webp', alt:'Garden barbecue at Grotta Resort',
  description:'Grills lit around golden hour in the resort gardens. Food is cooked simply and shared outdoors.',
  price:{type:'from', amount:40, currency:'USD', display:'From $40'}, priceBasis:null, duration:'Evening',
  inclusion:'paid', booking:'open', conditions:[], journeys:[], planner:true, issues:['Q-PRICE-BASIS'] },

{ id:'live-cooking', name:'Live Cooking', scope:'resort', location:'Grotta Resort', media:'cooking', highlights:[], category:'dining', status:'operating', feature:'card', tag:'Kitchen Experience',
  img:'images/experiences/o-dsc05591.webp', alt:'Live cooking session with the chef',
  description:'A hands-on session in the kitchen with our chef: techniques, ingredients and the stories behind highland cuisine.',
  price:{type:'from', amount:25, currency:'USD', display:'From $25'}, priceBasis:null, duration:'2 hours',
  inclusion:'paid', booking:'open', conditions:[], journeys:[], planner:true, issues:['Q-PRICE-BASIS'] },

{ id:'cave-cafe', name:'Cave Café', scope:'resort', location:'Grotta Resort', media:'cafe', highlights:[], category:'dining', status:'operating', feature:'card', tag:'Signature',
  img:'images/experiences/o-av7i5521.webp', alt:'Cave Café',
  description:'Coffee and a selection of spirits among the cave’s stone walls: cool, quiet and open all day. Priced à la carte.',
  price:{type:'a-la-carte', amount:null, currency:'USD', display:'À la carte'}, priceBasis:'per item', duration:'All day',
  inclusion:'a-la-carte', booking:'open', conditions:[], journeys:[], planner:false, issues:['Q-NOT-IN-PLANNER'] },

{ id:'bonfire-evenings', name:'Bonfire Evenings', scope:'resort', location:'Grotta Resort', media:'bonfire', highlights:[], category:'dining', status:'operating', feature:'card', tag:'Evening',
  img:'images/experiences/o-dsc03988copy.webp', alt:'Bonfire evening at Grotta Resort',
  description:'An evening fire for conversation, stories and warmth after dark.',
  price:{type:'by-arrangement', amount:null, currency:'USD', display:'By arrangement'}, priceBasis:null, duration:'Selected evenings',
  inclusion:'on-request', booking:'by-arrangement', conditions:['Subject to weather, occupancy and prior arrangement.'],
  journeys:[], planner:true, issues:['Q-BONFIRE-PRICE'] },

{ id:'sip-paint', name:'Sip & Paint', scope:'resort', location:'Grotta Resort', media:'paint', highlights:[], category:'dining', status:'operating', feature:'card', tag:'Creative',
  img:'images/experiences/o-painting.webp', alt:'Sip and Paint session',
  description:'A guided painting session with a glass of wine and a canvas, at an unhurried pace.',
  price:{type:'from', amount:15, currency:'USD', display:'From $15'}, priceBasis:null, duration:'2 hours · Afternoon',
  inclusion:'paid', booking:'open', conditions:[], journeys:[], planner:true, issues:['Q-PRICE-BASIS'] },

{ id:'movie-room', name:'Movie Room', scope:'resort', location:'Grotta Resort', media:'movie', highlights:[], category:'dining', status:'operating', feature:'card', tag:'Entertainment',
  img:'images/experiences/movie-900.webp', alt:'A lit screen in a dark private cinema room',
  description:'Private screenings with blankets and a film chosen for the evening.',
  price:{type:'included', amount:0, currency:'USD', display:'Included with select rooms'}, priceBasis:null, duration:'With select rooms',
  inclusion:'select-rooms', booking:'open', conditions:['Included with select room types only. Not available as a standalone booking.'],
  journeys:['family-discovery'], planner:false, issues:['Q-SELECT-ROOMS'] },

{ id:'farm-experience', name:'Farm Experience', scope:'resort', location:'Grotta Resort', media:'farm', highlights:[], category:'farm', status:'operating', feature:'card', tag:'Morning Ritual',
  img:'images/experiences/o-dsc04076.webp', alt:'Farm at Grotta Resort',
  description:'Collect eggs and meet the animals on the resort farm before the day begins.',
  price:{type:'included', amount:0, currency:'USD', display:'Included'}, priceBasis:null, duration:'1 hour · Morning',
  inclusion:'in-house', booking:'open', conditions:[], journeys:['family-discovery'], planner:true, issues:[] },

{ id:'highland-gardens', name:'Highland Gardens', scope:'resort', location:'Grotta Resort', media:'gardens', highlights:[], category:'farm', status:'operating', feature:'card', tag:'Open Space',
  img:'images/experiences/o-thegardens.webp', alt:'Gardens at Grotta Resort',
  description:'Landscaped gardens for walks, play and quiet time, open all day. Guided tours are available in the morning.',
  price:{type:'included', amount:0, currency:'USD', display:'Included'}, priceBasis:null, duration:'All day',
  inclusion:'in-house', booking:'open', conditions:[], journeys:['family-discovery'], planner:true, issues:[] },

{ id:'heritage-welcome', name:'Heritage Welcome', scope:'resort', location:'Grotta Resort', media:null, highlights:[], category:'farm', status:'operating', feature:'card', tag:'Traditional Drums',
  sym:'◇', /* images/drums.png is missing from the project; add a photo and restore img/alt */
  description:'A Rwandan drumming performance to welcome your group to Grotta or to add a cultural moment to a celebration.',
  price:{type:'included', amount:0, currency:'USD', display:'Included'}, priceBasis:null, duration:'Open daily',
  inclusion:'in-house', booking:'open', conditions:[], journeys:[], planner:true, issues:['Q-HERITAGE-HOURS'] },

{ id:'agati', name:'Agati', scope:'resort', location:'Grotta Resort', media:null, highlights:[], category:'sport', status:'operating', feature:'card', tag:'Traditional Game', sym:'◈',
  description:'A traditional Rwandan game passed down through generations, played with skill and quick wit.',
  price:{type:'included', amount:0, currency:'USD', display:'Included'}, priceBasis:null, duration:'By arrangement',
  inclusion:'in-house', booking:'by-arrangement', conditions:[], journeys:[], planner:true, issues:[] },

{ id:'ubute', name:'Ubute', scope:'resort', location:'Grotta Resort', media:null, highlights:[], category:'sport', status:'operating', feature:'card', tag:'Traditional Game', sym:'◉',
  description:'A game of community and connection, rooted in Rwandan tradition and as much about togetherness as winning.',
  price:{type:'included', amount:0, currency:'USD', display:'Included'}, priceBasis:null, duration:'By arrangement',
  inclusion:'in-house', booking:'by-arrangement', conditions:[], journeys:[], planner:true, issues:['Q-UBUTE-SPELLING'] },

{ id:'agapira', name:'Agapira', scope:'resort', location:'Grotta Resort', media:null, highlights:[], category:'sport', status:'operating', feature:'card', tag:'Traditional Game', sym:'◈',
  description:'A traditional highland pastime, learned from local guides and shared informally, and with a laugh.',
  price:{type:'included', amount:0, currency:'USD', display:'Included'}, priceBasis:null, duration:'By arrangement',
  inclusion:'in-house', booking:'by-arrangement', conditions:[], journeys:[], planner:true, issues:[] },

{ id:'ikibariko', name:'Ikibariko', scope:'resort', location:'Grotta Resort', media:'ikibariko', highlights:[], category:'sport', status:'operating', feature:'card', tag:'Traditional Game',
  img:'images/experiences/o-ikibariko.webp', alt:'Ikibariko game',
  description:'A traditional Rwandan game of strategy and patience, a quiet counterpoint to the more active experiences at Grotta.',
  price:{type:'included', amount:0, currency:'USD', display:'Included'}, priceBasis:null, duration:'By arrangement',
  inclusion:'in-house', booking:'by-arrangement', conditions:[], journeys:[], planner:true, issues:[] },

{ id:'igisoro', name:'Igisoro', scope:'resort', location:'Grotta Resort', media:'igisoro', highlights:[], category:'sport', status:'operating', feature:'card', tag:'Traditional Game',
  img:'images/experiences/o-nigisoro.webp', alt:'Igisoro board game',
  description:'Rwanda’s classic board game of strategy, played with smooth stones and shared by local guides with their guests.',
  price:{type:'included', amount:0, currency:'USD', display:'Included'}, priceBasis:null, duration:'By arrangement',
  inclusion:'in-house', booking:'by-arrangement', conditions:[], journeys:[], planner:true, issues:[] },

{ id:'cave-spa', name:'Cave Spa', scope:'resort', location:'Grotta Resort', media:'spa-cave', highlights:[], category:'soon', status:'coming-soon', feature:'card', tag:'Coming Soon',
  img:'images/experiences/o-av7i2009.webp', alt:'Cave Spa (coming soon)',
  description:'A future wellness concept at Grotta. Details and an opening timeline have not been confirmed, and it cannot be booked yet.',
  price:{type:'none', amount:null, currency:'USD', display:'Coming soon'}, priceBasis:null, duration:null,
  inclusion:'on-request', booking:'coming-soon', conditions:['Not open. Not available to book.'],
  journeys:[], planner:false, issues:[] },

/* ───────────── BEYOND GROTTA RESORT ───────────── */
{ id:'gorilla-trekking', name:'Gorilla Trekking', scope:'beyond', location:'Volcanoes National Park', media:'highlands', highlights:[], category:'wildlife', status:'operating', feature:'hero', tag:'Once in a Lifetime',
  description:'A guided trek in Volcanoes National Park to spend time with mountain gorillas. Grotta Resort is 2 km from the park and arranges the day with you.',
  price:{type:'plus', amount:600, currency:'USD', display:'$600+'}, priceBasis:null, duration:'Full day',
  inclusion:'paid', booking:'on-request',
  conditions:['Gorilla trekking permit is not included. Grotta Resort can assist with the permit process, subject to availability.'],
  journeys:['wildlife-explorer','ultimate-rwanda'], planner:true, issues:['Q-GORILLA-PRICE','Q-PRICE-BASIS'] },

{ id:'ebike-tour', name:'E-Bike Tours', scope:'beyond', location:'Northern Rwanda', media:'bike', highlights:['All fitness levels, from easy to challenging'], category:'wildlife', status:'operating', feature:'spread', tag:'Electric Exploration',
  description:'Electric mountain bikes for rides from gentle scenic loops to volcano-ridge challenges, for riders of every level.',
  price:{type:'on-request', amount:null, currency:'USD', display:'On request'}, priceBasis:null, duration:null,
  inclusion:'on-request', booking:'on-request',
  conditions:['Grotta coordinates E-Bike Tours through external operators. Price and details are confirmed when you inquire.'],
  journeys:['wildlife-explorer','adventure-journey'], planner:true, issues:['Q-EBIKE-OPERATOR'] },

{ id:'volcano-hiking', name:'Volcano Hiking', scope:'beyond', location:'Northern Rwanda', media:'hiking', highlights:['Dawn treks & morning departures','Easy to challenging, for all levels','Trail snacks & water included'], category:'wildlife', status:'operating', feature:'spread', tag:'Highland Trails',
  description:'Guided hikes from easy garden walks to demanding volcanic summit trails, matched to your fitness and the weather on the day.',
  price:{type:'from', amount:55, currency:'USD', display:'From $55'}, priceBasis:null, duration:'2–7 hours',
  inclusion:'paid', booking:'on-request', conditions:[],
  journeys:['adventure-journey'], planner:true, issues:['Q-PRICE-BASIS','Q-CARD-PRICES-BLANK'] },

{ id:'golden-monkey-trek', name:'Golden Monkey Trek', scope:'beyond', location:'Northern Rwanda', media:null, highlights:[], category:'wildlife', status:'operating', feature:'card', tag:'Wildlife',
  sym:'◈',
  description:'A lighter alternative to gorilla trekking, spent with golden monkeys. Grotta Resort can assist with permit arrangements, subject to availability.',
  price:{type:'on-request', amount:null, currency:'USD', display:'On request'}, priceBasis:null, duration:'Half day',
  inclusion:'on-request', booking:'on-request', conditions:['Permit cost is separate.'],
  journeys:['wildlife-explorer'], planner:true, issues:['Q-GM-PRICE'] },

{ id:'virunga-experience', name:'Virunga Experience', scope:'beyond', location:'Northern Rwanda', media:null, highlights:[], category:'wildlife', status:'operating', feature:'card', tag:'Scenic',
  sym:'◇',
  description:'A half-day journey into the Virunga landscape, with scenic routes and viewpoints across one of Africa’s great volcanic ranges.',
  price:{type:'fixed', amount:80, currency:'USD', display:'$80'}, priceBasis:null, duration:'Half day',
  inclusion:'paid', booking:'on-request', conditions:[], journeys:[], planner:true, issues:['Q-PRICE-BASIS','Q-CARD-PRICES-BLANK','Q-VIRUNGA-IMAGE'] },

{ id:'sunset-trails', name:'Sunset Trails', scope:'beyond', location:'Northern Rwanda', media:null, highlights:[], category:'adventure', status:'operating', feature:'card', tag:'Golden Hour',
  sym:'◉',
  description:'A guided walk to elevated viewpoints at dusk, to watch the volcanoes change colour as the light goes.',
  price:{type:'fixed', amount:35, currency:'USD', display:'$35'}, priceBasis:null, duration:'2 hours · Evening',
  inclusion:'paid', booking:'on-request', conditions:[], journeys:['adventure-journey'], planner:true, issues:['Q-PRICE-BASIS','Q-CARD-PRICES-BLANK'] },

{ id:'photography-walks', name:'Photography Walks', scope:'beyond', location:null, media:null, highlights:[], category:'adventure', status:'operating', feature:'card', tag:'Visual',
  sym:'◈',
  description:'A dawn walk with volcanic backdrops and composition guidance. The Grotta team confirms the location when you inquire.',
  price:{type:'on-request', amount:null, currency:'USD', display:'On request'}, priceBasis:null, duration:'2 hours · Dawn',
  inclusion:'on-request', booking:'on-request', conditions:[], journeys:[], planner:true, issues:['Q-PHOTO-LOCATION','Q-NOT-IN-PLANNER'] },

{ id:'kayaking', name:'Kayaking', scope:'beyond', location:'Northern Rwanda', media:'kayak', highlights:[], category:'adventure', status:'operating', feature:'card', tag:'Water',
  sym:'◇',
  description:'Paddle highland waterways and see a landscape more often viewed from above.',
  price:{type:'fixed', amount:40, currency:'USD', display:'$40'}, priceBasis:null, duration:'2–3 hours',
  inclusion:'paid', booking:'on-request', conditions:[], journeys:['adventure-journey'], planner:true, issues:['Q-PRICE-BASIS','Q-CARD-PRICES-BLANK'] },

{ id:'fishing', name:'Fishing', scope:'beyond', location:'Northern Rwanda', media:'fishing', highlights:[], category:'adventure', status:'operating', feature:'card', tag:'Water Sport',
  img:'images/experiences/o-fishing.webp', alt:'Fishing at dawn',
  description:'An early-morning outing on quiet water. Rods and guides are provided.',
  price:{type:'fixed', amount:50, currency:'USD', display:'$50'}, priceBasis:null, duration:'Half day · Dawn',
  inclusion:'paid', booking:'on-request', conditions:[], journeys:[], planner:true, issues:['Q-PRICE-BASIS','Q-CARD-PRICES-BLANK'] },

{ id:'bike-rental', name:'Bike Rental', scope:'beyond', location:'Musanze', media:null, highlights:[], category:'adventure', status:'operating', feature:'card', tag:'Two Wheels',
  img:'images/experiences/o-bike.webp', alt:'Bicycle rental',
  description:'Classic bicycles for self-guided rides along village tracks and countryside roads around Musanze.',
  price:{type:'fixed', amount:35, currency:'USD', display:'$35'}, priceBasis:null, duration:'Half or full day',
  inclusion:'paid', booking:'on-request', conditions:[], journeys:[], planner:true, issues:['Q-PRICE-BASIS','Q-CARD-PRICES-BLANK'] },

{ id:'community-visits', name:'Community Visits', scope:'beyond', location:'Musanze', media:'community', highlights:[], category:'culture', status:'operating', feature:'card', tag:'Cultural',
  img:'images/experiences/o-dsf9609.webp', alt:'Community visit in Musanze',
  description:'A half-day visit to meet the people whose traditions shape life in Musanze, arranged with care and cultural sensitivity.',
  price:{type:'fixed', amount:65, currency:'USD', display:'$65'}, priceBasis:null, duration:'Half day',
  inclusion:'paid', booking:'on-request', conditions:[], journeys:[], planner:true, issues:['Q-PRICE-BASIS','Q-CARD-PRICES-BLANK','Q-ULTIMATE-GENERIC'] },

{ id:'cultural-performances', name:'Cultural Performances', scope:'beyond', location:null, media:'dance', highlights:[], category:'culture', status:'operating', feature:'card', tag:'Heritage',
  img:'images/experiences/o-_dsf9634.webp', alt:'Traditional Rwandan dance',
  description:'Traditional Rwandan music, dance and storytelling in an intimate private evening setting. The Grotta team confirms the venue when you inquire.',
  price:{type:'fixed', amount:80, currency:'USD', display:'$80'}, priceBasis:null, duration:'2 hours · Evening',
  inclusion:'paid', booking:'on-request', conditions:[], journeys:[], planner:true, issues:['Q-PERFORMANCE-LOCATION','Q-PRICE-BASIS','Q-CARD-PRICES-BLANK','Q-ULTIMATE-GENERIC'] },

{ id:'sawa-experience', name:'Sawa Experience', scope:'beyond', location:'Northern Rwanda', media:null, highlights:[], category:'culture', status:'operating', feature:'card', tag:'Local Life', sym:'◇',
  description:'An immersive visit with the local Sawa community: their craft, their rhythm and their welcome.',
  price:{type:'fixed', amount:20, currency:'USD', display:'$20'}, priceBasis:null, duration:'2–3 hours',
  inclusion:'paid', booking:'on-request', conditions:[], journeys:[], planner:true, issues:['Q-PRICE-BASIS','Q-CARD-PRICES-BLANK','Q-ULTIMATE-GENERIC'] },

{ id:'sooko-experience', name:'Sooko Experience', scope:'beyond', location:'Musanze', media:null, highlights:[], category:'culture', status:'operating', feature:'card', tag:'Local Life', sym:'◈',
  description:'A visit to the local Sooko market in the heart of Musanze: colour, trade and everyday community life.',
  price:{type:'fixed', amount:10, currency:'USD', display:'$10'}, priceBasis:null, duration:'2 hours',
  inclusion:'paid', booking:'on-request', conditions:[], journeys:[], planner:true, issues:['Q-PRICE-BASIS','Q-CARD-PRICES-BLANK','Q-ULTIMATE-GENERIC'] },

{ id:'ikirenge-experience', name:'Ikirenge Experience', scope:'beyond', location:'Northern Rwanda', media:null, highlights:[], category:'culture', status:'operating', feature:'card', tag:'Local Life', sym:'◉',
  description:'A walk through the Ikirenge neighbourhood: artisan workshops, local life and stories of everyday Rwanda.',
  price:{type:'fixed', amount:20, currency:'USD', display:'$20'}, priceBasis:null, duration:'2–3 hours',
  inclusion:'paid', booking:'on-request', conditions:[], journeys:[], planner:true, issues:['Q-PRICE-BASIS','Q-CARD-PRICES-BLANK','Q-ULTIMATE-GENERIC'] },

{ id:'local-beer-brewing', name:'Local Beer Brewing', scope:'beyond', location:'Northern Rwanda', media:'beer', highlights:[], category:'taste', status:'operating', feature:'card', tag:'Brewing',
  img:'images/experiences/o-beer.webp', alt:'Local beer brewing',
  description:'A hands-on session with a local brewer in traditional Rwandan beer making, using grain, open fire and shared know-how.',
  price:{type:'fixed', amount:50, currency:'USD', display:'$50'}, priceBasis:null, duration:'3 hours',
  inclusion:'paid', booking:'on-request', conditions:[], journeys:[], planner:true, issues:['Q-PRICE-BASIS','Q-CARD-PRICES-BLANK'] },

{ id:'chocolate-experience', name:'Chocolate Experience', scope:'beyond', location:'Northern Rwanda', media:'chocolate', highlights:[], category:'taste', status:'operating', feature:'card', tag:'Artisan',
  img:'images/experiences/o-coffee.webp', alt:'Dried beans heaped in a sack',
  description:'A guided journey from cacao bean to finished bar, through Rwanda’s emerging chocolate culture, with tastings throughout.',
  price:{type:'fixed', amount:35, currency:'USD', display:'$35'}, priceBasis:null, duration:'2 hours',
  inclusion:'paid', booking:'on-request', conditions:[], journeys:[], planner:true, issues:['Q-PRICE-BASIS','Q-CARD-PRICES-BLANK','Q-CHOCOLATE-IMAGE'] },

{ id:'bigogwe-coffee', name:'Ibere rya Bigogwe (Bigogwe Coffee)', scope:'beyond', location:'Northern Rwanda', media:'bigogwe', highlights:[], category:'taste', status:'operating', feature:'card', tag:'Highland Culture',
  img:'images/experiences/o-testing.webp', alt:'Bigogwe highlands',
  description:'A half-day journey into the Bigogwe highlands: local life, landscape and tradition, at the pace of the mountains.',
  price:{type:'fixed', amount:50, currency:'USD', display:'$50'}, priceBasis:null, duration:'Half day',
  inclusion:'paid', booking:'on-request', conditions:[], journeys:[], planner:true, issues:['Q-BIGOGWE-NAME','Q-PRICE-BASIS','Q-CARD-PRICES-BLANK'] },

{ id:'musanze-nature-walk', name:'Musanze Nature Walk', scope:'beyond', location:'Musanze', media:'scenicwalk', highlights:['Expert local guide throughout','Suitable for all fitness levels','Private group bookings available'], category:'group', status:'operating', feature:'group', tag:'Group · Nature',
  description:'A guided walk through the natural environments around Musanze, with volcanic soil underfoot and the volcanoes overhead. Suited to groups exploring together.',
  price:{type:'from', amount:25, currency:'USD', display:'From $25'}, priceBasis:'per person', duration:'2–3 hours · Morning departure',
  inclusion:'paid', booking:'on-request', conditions:['Group rates available.'],
  journeys:[], planner:true, issues:['Q-CARD-PRICES-BLANK'] }
];

/* Inquiry channel. The ONLY place the WhatsApp number is set for this page.
   Confirmed by Grotta management: +250 796 149 891. The website never sends anything: it opens a pre-filled
   chat and the guest must press Send. See docs/experiences-inquiry-channels.md. */
window.GROTTA_INQUIRY_CHANNELS = {
  whatsapp: {number:'250796149891', display:'+250 796 149 891', enabled:true, verified:true}
};

/* Convenience lookups */
window.GROTTA_EXPERIENCE_BY_ID = Object.fromEntries(window.GROTTA_EXPERIENCES.map(e => [e.id, e]));

<?php

namespace App\Support;

class SurveyCatalog
{
    public static function languages(): array
    {
        return [
            'en' => ['label' => 'English', 'short' => 'EN', 'native' => 'English'],
            'hi' => ['label' => 'Hinglish', 'short' => 'HI', 'native' => 'Hinglish'],
            'bn' => ['label' => 'Bengali', 'short' => 'BN', 'native' => 'বাংলা'],
        ];
    }

    public static function cities(): array
    {
        return [
            'Kolkata' => [
                'label' => ['en' => 'Kolkata', 'hi' => 'Kolkata', 'bn' => 'কলকাতা'],
                'hubs' => [
                    'Gariahat / Ballygunge',
                    'New Market / Esplanade',
                    'Camac Street / Park Street',
                    'Hatibagan / Shyambazar',
                    'Burrabazar',
                    'Salt Lake (Bidhannagar)',
                    'Sector V / New Town',
                    'Tollygunge / Southern Avenue',
                    'Behala / Kasba',
                    'Dum Dum / Park Circus',
                    'Other Kolkata Area',
                ],
            ],
            'Delhi NCR' => [
                'label' => ['en' => 'Delhi NCR', 'hi' => 'Delhi NCR', 'bn' => 'দিল্লি NCR'],
                'hubs' => [
                    'Noida Sector 18 / 62 / 63',
                    'Greater Noida / Noida Ext.',
                    'South Delhi (GK / Lajpat / Shahpur Jat)',
                    'Central / Old Delhi (Chandni Chowk / Karol Bagh)',
                    'West Delhi (Rajouri / Janakpuri)',
                    'Gurugram (Galleria / CyberHub / Sec 29)',
                    'Ghaziabad (Indirapuram / Vaishali / Raj Nagar)',
                    'Faridabad',
                    'Other Delhi NCR Area',
                ],
            ],
            'Other' => [
                'label' => ['en' => 'Other City', 'hi' => 'Other City', 'bn' => 'অন্যান্য শহর'],
                'hubs' => ['Other Area'],
            ],
        ];
    }

    public static function categories(): array
    {
        return [
            'boutique' => [
                'track' => 'product',
                'short' => 'Boutique / Ethnic',
                'label' => ['en' => 'Boutique / Ethnic Wear / Apparel', 'hi' => 'Boutique / Ethnic Wear / Kapde', 'bn' => 'বুটিক / এথনিক ওয়্যার / পোশাক'],
                'min_benchmark' => 10,
            ],
            'jewellery' => [
                'track' => 'product',
                'short' => 'Jewellery / Accessories',
                'label' => ['en' => 'Jewellery / Imitation / Accessories', 'hi' => 'Jewellery / Accessories', 'bn' => 'গয়না / ইমিটেশন / অ্যাক্সেসরিজ'],
                'min_benchmark' => 5,
            ],
            'retail' => [
                'track' => 'product',
                'short' => 'Local Retail',
                'label' => ['en' => 'Local Retail (Footwear, Decor, Electronics, Gifts)', 'hi' => 'Retail Shop (Footwear, Decor, Electronics, Gifts)', 'bn' => 'খুচরো দোকান (জুতো, ডেকর, ইলেকট্রনিক্স, গিফট)'],
                'min_benchmark' => 10,
            ],
            'food' => [
                'track' => 'product',
                'short' => 'Food / Bakery',
                'label' => ['en' => 'Home Baker / Cloud Kitchen / Custom Gifting', 'hi' => 'Home Baker / Cloud Kitchen / Food', 'bn' => 'হোম বেকার / ক্লাউড কিচেন / খাবার'],
                'min_benchmark' => 8,
            ],
            'clinic' => [
                'track' => 'service',
                'short' => 'Clinic / Healthcare',
                'label' => ['en' => 'Clinic / Healthcare (Dental, Skin, Physio)', 'hi' => 'Clinic / Healthcare (Dental, Skin, Physio)', 'bn' => 'ক্লিনিক / স্বাস্থ্যসেবা (ডেন্টাল, স্কিন, ফিজিও)'],
                'min_benchmark' => 10,
            ],
            'salon_services' => [
                'track' => 'service',
                'short' => 'Salon / Local Services',
                'label' => ['en' => 'Salon / Gym / Coaching / Interior / Real Estate', 'hi' => 'Salon / Gym / Coaching / Local Services', 'bn' => 'সেলুন / জিম / কোচিং / লোকাল সার্ভিস'],
                'min_benchmark' => 7,
            ],
            'other' => [
                'track' => 'product',
                'short' => 'Other',
                'label' => ['en' => 'Other Business', 'hi' => 'Other Business', 'bn' => 'অন্যান্য ব্যবসা'],
                'min_benchmark' => 0,
            ],
        ];
    }

    public static function trackForCategory(?string $category): string
    {
        $cats = self::categories();

        return $cats[$category]['track'] ?? 'product';
    }

    public static function followUpStatuses(): array
    {
        return [
            'new' => ['label' => 'New Lead', 'color' => 'slate'],
            'contacted' => ['label' => 'Contacted', 'color' => 'blue'],
            'demo_sent' => ['label' => 'Demo Sent', 'color' => 'amber'],
            'trial_active' => ['label' => 'Trial Active', 'color' => 'emerald'],
            'converted' => ['label' => 'Paid Customer', 'color' => 'green'],
            'dropped' => ['label' => 'Not Moving Ahead', 'color' => 'rose'],
        ];
    }

    public static function ui(): array
    {
        return [
            'en' => [
                'app_title' => 'MSME Field Market Research',
                'app_sub' => 'LinkingRoad Social-to-WhatsApp Validation • Unlimited Logging',
                'opening_title' => 'Opening Statement (Read First)',
                'opening_body' => 'Hello! We are conducting a short 2–5 minute survey to understand how small businesses manage social media, customer enquiries, and WhatsApp orders. We are not selling anything today—we just need your honest feedback.',
                'sec_business' => 'Business & Verification Details',
                'lbl_business_name' => 'Business Name',
                'lbl_owner_name' => 'Owner / Decision-Maker Name',
                'lbl_owner_mobile' => "Owner's Mobile / Landline Number",
                'hint_mobile' => 'Mandatory • 12-digit number (e.g. 919830012345)',
                'lbl_category' => 'Business Category',
                'lbl_city' => 'City',
                'lbl_hub' => 'Market / Area Hub',
                'lbl_hub_other' => 'Specify Area / Market',
                'lbl_interviewer' => 'Interviewer Name',
                'lbl_visit_date' => 'Survey Date',
                'lbl_pin' => 'Field Access PIN',
                'sec_part1' => 'Part 1: Social Media & Content Creation',
                'sec_part2' => 'Part 2: Customer Enquiries & WhatsApp Sales',
                'sec_part3' => 'Part 3: Product Concept & Market Validation',
                'concept_badge' => 'CONCEPT REVEAL — READ ONLY NOW',
                'concept_body' => 'Imagine one mobile app where you click a product photo, create a ready-made post or Reel using templates, and publish directly to Instagram/Facebook. The app auto-replies to comments, connects interested customers to WhatsApp, and helps manage your product catalogue, pricing, orders, and online payments right inside WhatsApp.',
                'sec_verify' => 'Proof of Visit & Interviewer Notes',
                'lbl_warmth' => 'Interviewer Warmth Score (Real Pain vs. Polite Yes)',
                'lbl_quote' => 'One Exact Customer Quote (Optional)',
                'ph_quote' => 'Write 1 raw sentence the owner said about their biggest headache...',
                'lbl_photo' => 'Proof Photo (Visiting Card / Shopfront)',
                'hint_photo' => 'Optional • JPG/PNG/WebP, max 8MB',
                'lbl_gps' => 'Capture GPS Location Pin',
                'btn_gps' => 'Capture Current GPS',
                'btn_submit' => 'Save Survey Response',
                'btn_reset' => 'Clear Draft',
                'lbl_eligible' => 'Pre-screen check: Speaking with the owner/decision-maker (not a franchise store manager).',
                'lbl_track_switch' => 'Q6 Answer Set:',
                'track_product' => 'Product / Retail',
                'track_service' => 'Clinic / Service',
                'lbl_q1_primary' => 'Which single source brings the MOST enquiries? (Optional)',
                'lbl_q2_last' => 'When did you last post a product/service photo or Reel?',
                'lbl_q2_chal' => 'What is your biggest challenge in creating content? (Select all that apply)',
                'lbl_q7_hint' => 'Select UP TO 2 features (choosing F clears others)',
                'lbl_q8_tool' => 'Which tool did/do you use?',
                'lbl_q8_gap' => 'Biggest gap / why did you stop?',
                'lbl_q10_wa_consent' => 'Permission to send beta/demo updates on WhatsApp',
                'lbl_q10_wa_same' => 'Use the same Owner Mobile Number above',
                'lbl_q10_wa_other' => 'Different WhatsApp number (optional)',
                'thanks_title' => 'Survey Saved!',
                'thanks_sub' => 'Thank you. Response stored safely in the central admin analytics database.',
                'btn_new' => 'Log Another Survey',
            ],
            'hi' => [
                'app_title' => 'MSME Field Market Research',
                'app_sub' => 'LinkingRoad Social-to-WhatsApp Survey • Unlimited Entries',
                'opening_title' => 'Opening Statement (Pehle Yeh Padhein)',
                'opening_body' => 'Namaste! Hum ek 2–5 minute ka chhota survey kar rahe hain yeh samajhne ke liye ki small businesses social media, customer enquiries aur WhatsApp orders kaise manage karte hain. Aaj hum kuch bech nahi rahe—bas aapka honest feedback chahiye.',
                'sec_business' => 'Business aur Verification Details',
                'lbl_business_name' => 'Business ka Naam',
                'lbl_owner_name' => 'Owner / Decision-Maker ka Naam',
                'lbl_owner_mobile' => 'Owner ka Mobile / Landline Number',
                'hint_mobile' => 'Zaroori (Mandatory) • 12-digit number (jaise 919830012345)',
                'lbl_category' => 'Business Category',
                'lbl_city' => 'City (Shehar)',
                'lbl_hub' => 'Market / Area Hub',
                'lbl_hub_other' => 'Area / Market ka Naam likhein',
                'lbl_interviewer' => 'Interviewer ka Naam',
                'lbl_visit_date' => 'Survey Date',
                'lbl_pin' => 'Field Access PIN',
                'sec_part1' => 'Part 1: Social Media aur Content Creation',
                'sec_part2' => 'Part 2: Customer Enquiries aur WhatsApp Sales',
                'sec_part3' => 'Part 3: Product Concept aur Market Validation',
                'concept_badge' => 'CONCEPT REVEAL — SIRF ABHI SUNAAYEIN',
                'concept_body' => 'Sochiye ek mobile app hai jahan aap product ki photo click karke ready-made templates se post ya Reel bana sakte hain aur directly Instagram/Facebook par publish kar sakte hain. App comments ka automatic reply karega, interested customers ko WhatsApp par connect karega, aur wahin product catalogue, pricing, order aur online payment manage karne mein help karega.',
                'sec_verify' => 'Visit Proof aur Interviewer Notes',
                'lbl_warmth' => 'Warmth Score (Asli dard tha ya sirf polite "Yes"?)',
                'lbl_quote' => 'Owner ka 1 Exact Quote (Optional)',
                'ph_quote' => 'Unki sabse badi dikkat ke baare mein 1 seedha sentence likhein...',
                'lbl_photo' => 'Proof Photo (Visiting Card / Shopfront)',
                'hint_photo' => 'Optional • JPG/PNG/WebP, max 8MB',
                'lbl_gps' => 'GPS Location Pin Capture Karein',
                'btn_gps' => 'Current GPS Pin Lein',
                'btn_submit' => 'Survey Save Karein',
                'btn_reset' => 'Draft Clear Karein',
                'lbl_eligible' => 'Pre-screen: Hum owner/decision-maker se baat kar rahe hain (franchise manager nahi).',
                'lbl_track_switch' => 'Q6 Options Mode:',
                'track_product' => 'Product / Retail',
                'track_service' => 'Clinic / Service',
                'lbl_q1_primary' => 'Sabse zyada enquiries kis EK jagah se aati hain? (Optional)',
                'lbl_q2_last' => 'Last time aapne product/service photo ya Reel kab post kiya tha?',
                'lbl_q2_chal' => 'Content banane mein sabse badi problem kya aati hai? (1 ya zyada chunein)',
                'lbl_q7_hint' => 'Sabse useful 2 features chunein (F chunne par baaki hat jayenge)',
                'lbl_q8_tool' => 'Kaunsa tool use kiya / kar rahe hain?',
                'lbl_q8_gap' => 'Sabse badi kami / kyun chhoda?',
                'lbl_q10_wa_consent' => 'WhatsApp par beta/demo update bhejne ki permission mili?',
                'lbl_q10_wa_same' => 'Upar wala hi Owner Mobile Number use karein',
                'lbl_q10_wa_other' => 'Alag WhatsApp number (optional)',
                'thanks_title' => 'Survey Save Ho Gaya!',
                'thanks_sub' => 'Shukriya! Response admin analytics database mein securely save ho chuka hai.',
                'btn_new' => 'Agla Survey Karein',
            ],
            'bn' => [
                'app_title' => 'MSME ফিল্ড মার্কেট রিসার্চ',
                'app_sub' => 'LinkingRoad সোশ্যাল-টু-হোয়াটসঅ্যাপ সার্ভে • সীমাহীন এন্ট্রি',
                'opening_title' => 'শুরুর কথা (আগে এটি পড়ুন)',
                'opening_body' => 'নমস্কার! ছোট ব্যবসাগুলো কীভাবে সোশ্যাল মিডিয়া, কাস্টমার এনকোয়ারি এবং হোয়াটসঅ্যাপ অর্ডার সামলায় তা বুঝতে আমরা একটি ২–৫ মিনিটের ছোট সার্ভে করছি। আজ আমরা কিছু বিক্রি করছি না—শুধু আপনার সৎ মতামত জানতে চাই।',
                'sec_business' => 'ব্যবসা ও ভেরিফিকেশন তথ্য',
                'lbl_business_name' => 'ব্যবসার নাম',
                'lbl_owner_name' => 'মালিক / সিদ্ধান্ত গ্রহণকারীর নাম',
                'lbl_owner_mobile' => 'মালিকের মোবাইল / ল্যান্ডলাইন নম্বর',
                'hint_mobile' => 'বাধ্যতামূলক • ১২ সংখ্যার নম্বর (যেমন 919830012345)',
                'lbl_category' => 'ব্যবসার ধরন',
                'lbl_city' => 'শহর',
                'lbl_hub' => 'বাজার / এলাকা',
                'lbl_hub_other' => 'এলাকা / বাজারের নাম লিখুন',
                'lbl_interviewer' => 'সাক্ষাৎকার গ্রহণকারীর নাম',
                'lbl_visit_date' => 'সার্ভের তারিখ',
                'lbl_pin' => 'ফিল্ড অ্যাক্সেস পিন',
                'sec_part1' => 'পর্ব ১: সোশ্যাল মিডিয়া ও কনটেন্ট তৈরি',
                'sec_part2' => 'পর্ব ২: কাস্টমার এনকোয়ারি ও হোয়াটসঅ্যাপ বিক্রি',
                'sec_part3' => 'পর্ব ৩: প্রোডাক্ট কনসেপ্ট ও বাজার যাচাই',
                'concept_badge' => 'কনসেপ্ট রিভিল — শুধু এখনই পড়ে শোনান',
                'concept_body' => 'ধরুন একটি মোবাইল অ্যাপ আছে যেখানে আপনি পণ্যের ছবি তুলেই রেডি-মেড টেমপ্লেট দিয়ে পোস্ট বা রিল বানিয়ে সরাসরি ইনস্টাগ্রাম/ফেসবুকে পোস্ট করতে পারবেন। অ্যাপটি কমেন্টের অটোমেটিক উত্তর দেবে, আগ্রহী ক্রেতাকে হোয়াটসঅ্যাপে নিয়ে আসবে এবং সেখানেই ক্যাটালগ, দাম, অর্ডার ও অনলাইন পেমেন্ট সামলাতে সাহায্য করবে।',
                'sec_verify' => 'ভিজিটের প্রমাণ ও নোট',
                'lbl_warmth' => 'আগ্রহের স্কোর (সত্যিকারের সমস্যা না কি ভদ্র "হ্যাঁ"?)',
                'lbl_quote' => 'মালিকের ১টি আসল কথা (ঐচ্ছিক)',
                'ph_quote' => 'তাঁর সবচেয়ে বড় সমস্যা নিয়ে ১টি সরাসরি বাক্য লিখুন...',
                'lbl_photo' => 'প্রমাণ ছবি (ভিজিটিং কার্ড / দোকান)',
                'hint_photo' => 'ঐচ্ছিক • JPG/PNG/WebP, সর্বোচ্চ ৮MB',
                'lbl_gps' => 'GPS লোকেশন পিন নিন',
                'btn_gps' => 'বর্তমান GPS লোকেশন নিন',
                'btn_submit' => 'সার্ভে সেভ করুন',
                'btn_reset' => 'ড্রাফট মুছুন',
                'lbl_eligible' => 'প্রাথমিক যাচাই: আমরা মালিক/সিদ্ধান্ত গ্রহণকারীর সাথে কথা বলছি (ফ্র্যাঞ্চাইজি ম্যানেজার নয়)।',
                'lbl_track_switch' => 'Q6 অপশনের ধরন:',
                'track_product' => 'পণ্য / রিটেল',
                'track_service' => 'ক্লিনিক / সার্ভিস',
                'lbl_q1_primary' => 'সবচেয়ে বেশি এনকোয়ারি কোন ১টি মাধ্যম থেকে আসে? (ঐচ্ছিক)',
                'lbl_q2_last' => 'শেষ কবে পণ্য/সার্ভিসের ছবি বা রিল পোস্ট করেছিলেন?',
                'lbl_q2_chal' => 'কনটেন্ট বানাতে সবচেয়ে বড় সমস্যা কী হয়? (একাধিক বাছতে পারেন)',
                'lbl_q7_hint' => 'সবচেয়ে কাজের ২টি ফিচার বাছুন (F বাছলে বাকিগুলো মুছে যাবে)',
                'lbl_q8_tool' => 'কোন টুল ব্যবহার করেছেন / করছেন?',
                'lbl_q8_gap' => 'সবচেয়ে বড় ঘাটতি / কেন ছেড়ে দিলেন?',
                'lbl_q10_wa_consent' => 'হোয়াটসঅ্যাপে বিটা/ডেমো আপডেট পাঠানোর অনুমতি দিয়েছেন?',
                'lbl_q10_wa_same' => 'উপরের মালিকের মোবাইল নম্বরই ব্যবহার করুন',
                'lbl_q10_wa_other' => 'অন্য হোয়াটসঅ্যাপ নম্বর (ঐচ্ছিক)',
                'thanks_title' => 'সার্ভে সেভ হয়েছে!',
                'thanks_sub' => 'ধন্যবাদ! তথ্যটি অ্যাডমিন অ্যানালিটিক্স ডাটাবেসে সুরক্ষিতভাবে জমা হয়েছে।',
                'btn_new' => 'আরেকটি সার্ভে করুন',
            ],
        ];
    }

    /**
     * Standardized Questions: short English 'key_label' is used in Admin Charts/CSV
     * while 'text' / 'options' localize cleanly into en, hi (Hinglish), and bn (Bengali).
     */
    public static function questions(): array
    {
        return [
            'q1' => [
                'title' => ['en' => '1. Online Presence & Enquiry Sources', 'hi' => '1. Online Presence', 'bn' => '১. অনলাইন উপস্থিতি ও এনকোয়ারি উৎস'],
                'prompt' => [
                    'en' => 'Which platforms do you use for customer enquiries? (Select all that apply)',
                    'hi' => 'Aap apne business ke liye kaun se platforms se customer enquiries lete hain? (Sabhi apply hone wale chunein)',
                    'bn' => 'আপনার ব্যবসায় কোন কোন মাধ্যম থেকে কাস্টমার এনকোয়ারি আসে? (প্রযোজ্য সবগুলো বাছুন)',
                ],
                'analytics_title' => 'Q1. Enquiry Sources',
                'options' => [
                    'instagram' => ['short' => 'Instagram', 'en' => 'Instagram', 'hi' => 'Instagram', 'bn' => 'ইনস্টাগ্রাম'],
                    'facebook' => ['short' => 'Facebook', 'en' => 'Facebook', 'hi' => 'Facebook', 'bn' => 'ফেসবুক'],
                    'whatsapp' => ['short' => 'WhatsApp', 'en' => 'WhatsApp / WhatsApp Business', 'hi' => 'WhatsApp / WhatsApp Business', 'bn' => 'হোয়াটসঅ্যাপ / হোয়াটসঅ্যাপ বিজনেস'],
                    'google_other' => ['short' => 'Google / Other', 'en' => 'Google / Justdial / Other', 'hi' => 'Google / Justdial / Other', 'bn' => 'গুগল / জাস্টডায়াল / অন্যান্য'],
                    'walkin_referral' => ['short' => 'Walk-in / Referrals', 'en' => 'Walk-in / Word-of-mouth Referrals', 'hi' => 'Walk-in / Referrals', 'bn' => 'সরাসরি দোকান / রেফারেল'],
                    'none' => ['short' => 'No Social Media', 'en' => 'Do not use social media', 'hi' => 'Social media use nahi karte', 'bn' => 'সোশ্যাল মিডিয়া ব্যবহার করি না'],
                ],
            ],
            'q2_last' => [
                'title' => ['en' => '2. Content Creation', 'hi' => '2. Content Creation', 'bn' => '২. কনটেন্ট তৈরি'],
                'prompt' => [
                    'en' => 'When did you last post a product/service photo or Reel?',
                    'hi' => 'Aapne last time product/service photo ya Reel kab post kiya tha?',
                    'bn' => 'শেষ কবে আপনি পণ্য বা সার্ভিসের ছবি/রিল পোস্ট করেছেন?',
                ],
                'analytics_title' => 'Q2a. Posting Recency',
                'options' => [
                    'daily' => ['short' => 'Daily (Today/Yesterday)', 'en' => 'Today / Yesterday (Daily)', 'hi' => 'Aaj ya kal (Daily)', 'bn' => 'আজ বা গতকাল (প্রতিদিন)'],
                    'weekly' => ['short' => '2–7 days ago', 'en' => '2–7 days ago (Weekly)', 'hi' => '2–7 din pehle (Weekly)', 'bn' => '২–৭ দিন আগে (সাপ্তাহিক)'],
                    'monthly' => ['short' => '2–4 weeks ago', 'en' => '2–4 weeks ago (Occasionally)', 'hi' => '2–4 hafte pehle (Kabhi-kabhi)', 'bn' => '২–৪ সপ্তাহ আগে (মাঝে মাঝে)'],
                    'rarely' => ['short' => 'Over 1 month ago', 'en' => 'Over 1 month ago (Rarely)', 'hi' => '1 mahine se zyada pehle', 'bn' => '১ মাসের বেশি আগে (খুব কম)'],
                    'never' => ['short' => 'Never posted', 'en' => 'Never posted', 'hi' => 'Kabhi post nahi kiya', 'bn' => 'কখনো পোস্ট করিনি'],
                ],
            ],
            'q2_challenges' => [
                'analytics_title' => 'Q2b. Content Creation Challenges',
                'options' => [
                    'no_time' => ['short' => 'No Time', 'en' => 'Lack of time to post', 'hi' => 'Time nahi milta', 'bn' => 'সময় পাই না'],
                    'editing' => ['short' => 'Editing / Design', 'en' => 'Photo/video editing & design', 'hi' => 'Photo/video editing', 'bn' => 'ছবি/ভিডিও এডিটিং ও ডিজাইন'],
                    'no_ideas' => ['short' => 'No Content Ideas', 'en' => 'No content ideas / captions', 'hi' => 'Content ideas nahi milte', 'bn' => 'কনটেন্ট আইডিয়া পাই না'],
                    'costly' => ['short' => 'Too Expensive', 'en' => 'Professional content is costly', 'hi' => 'Professional content banana costly hai', 'bn' => 'প্রফেশনাল কনটেন্ট বানানো ব্যয়বহুল'],
                    'no_problem' => ['short' => 'No Problem', 'en' => 'No major difficulty', 'hi' => 'Koi problem nahi', 'bn' => 'বড় কোনো সমস্যা নেই'],
                ],
            ],
            'q3' => [
                'title' => ['en' => '3. Current Monthly Content Spend', 'hi' => '3. Current Spending', 'bn' => '৩. বর্তমান মাসিক খরচ'],
                'prompt' => [
                    'en' => 'Roughly how much do you spend monthly on freelancers, agencies, Canva, or boosted posts?',
                    'hi' => 'Kya aap freelancer, agency, Canva ya paid tools par kharch karte hain? Roughly monthly kitna?',
                    'bn' => 'ফ্রিল্যান্সার, এজেন্সি, Canva বা পেইড পোস্টে মাসে আনুমানিক কত খরচ করেন?',
                ],
                'analytics_title' => 'Q3. Current Monthly Spend',
                'options' => [
                    'none' => ['short' => '₹0 (None)', 'en' => 'No spending (₹0)', 'hi' => 'No spending (₹0)', 'bn' => 'কোনো খরচ নেই (₹0)'],
                    'below_500' => ['short' => 'Below ₹500', 'en' => 'Below ₹500 / month', 'hi' => 'Below ₹500', 'bn' => '₹৫০০-এর কম'],
                    '500_2000' => ['short' => '₹500–₹2,000', 'en' => '₹500–₹2,000 / month', 'hi' => '₹500–₹2,000', 'bn' => '₹৫০০–₹২,০০০'],
                    '2000_5000' => ['short' => '₹2,000–₹5,000', 'en' => '₹2,000–₹5,000 / month', 'hi' => '₹2,000–₹5,000', 'bn' => '₹২,০০০–₹৫,০০০'],
                    'above_5000' => ['short' => 'Above ₹5,000', 'en' => 'Above ₹5,000 / month', 'hi' => 'Above ₹5,000', 'bn' => '₹৫,০০০-এর বেশি'],
                ],
            ],
            'q4' => [
                'title' => ['en' => '4. Enquiry Reply Speed & Missed Leads', 'hi' => '4. Enquiry Management', 'bn' => '৪. এনকোয়ারির উত্তর ও মিসড লিড'],
                'prompt' => [
                    'en' => 'When someone asks for price or details on Instagram/Facebook, how quickly do you reply?',
                    'hi' => 'Jab koi Instagram/Facebook par price ya details poochta hai, toh kitni jaldi reply karte hain?',
                    'bn' => 'ইনস্টাগ্রাম/ফেসবুকে কেউ দাম বা তথ্য জানতে চাইলে কত দ্রুত উত্তর দেন?',
                ],
                'analytics_title' => 'Q4. Enquiry Response',
                'options' => [
                    'immediate' => ['short' => 'Instant (<15m)', 'en' => 'Reply immediately (<15 min)', 'hi' => 'Immediately reply karte hain (<15 min)', 'bn' => 'সাথে সাথে উত্তর দিই (<১৫ মিনিট)'],
                    'few_hours' => ['short' => 'Few Hours Delay', 'en' => 'Takes a few hours', 'hi' => 'Kuch ghante lag jaate hain', 'bn' => 'কয়েক ঘণ্টা লেগে যায়'],
                    'miss_busy' => ['short' => 'Missed in Busy Hours', 'en' => 'Missed during busy hours', 'hi' => 'Busy hours mein miss hoti hain', 'bn' => 'ব্যস্ত সময়ে মিস হয়ে যায়'],
                    'miss_regular' => ['short' => 'Regularly Missed', 'en' => 'Regularly miss enquiries', 'hi' => 'Regularly enquiries miss hoti hain', 'bn' => 'নিয়মিত এনকোয়ারি মিস হয়'],
                    'low_enquiries' => ['short' => 'Few IG/FB Enquiries', 'en' => 'Receive very few IG/FB enquiries', 'hi' => 'IG/FB par zyada enquiries nahi aati', 'bn' => 'IG/FB-তে বেশি এনকোয়ারি আসে না'],
                ],
            ],
            'q5' => [
                'title' => ['en' => '5. Daily WhatsApp Handoff Time', 'hi' => '5. WhatsApp Handoff', 'bn' => '৫. হোয়াটসঅ্যাপে ক্রেতা আনতে সময়'],
                'prompt' => [
                    'en' => 'How much daily time is spent moving IG/FB leads to WhatsApp and sharing photos/prices?',
                    'hi' => 'IG/FB se customers ko WhatsApp par laane aur photos, prices bhejne mein roz kitna time lagta hai?',
                    'bn' => 'IG/FB থেকে ক্রেতাকে হোয়াটসঅ্যাপে এনে ছবি, দাম ও তথ্য পাঠাতে দিনে কত সময় লাগে?',
                ],
                'analytics_title' => 'Q5. Daily WA Handoff Time',
                'options' => [
                    'under_15m' => ['short' => '<15 min/day', 'en' => 'Less than 15 min/day', 'hi' => '15 minutes se kam daily', 'bn' => 'দিনে ১৫ মিনিটের কম'],
                    '15_30m' => ['short' => '15–30 min/day', 'en' => '15–30 min/day', 'hi' => '15–30 minutes daily', 'bn' => 'দিনে ১৫–৩০ মিনিট'],
                    '30_60m' => ['short' => '30–60 min/day', 'en' => '30–60 min/day', 'hi' => '30–60 minutes daily', 'bn' => 'দিনে ৩০–৬০ মিনিট'],
                    'over_60m' => ['short' => '>1 hour/day', 'en' => 'Over 1 hour/day', 'hi' => '1 hour se zyada daily', 'bn' => 'দিনে ১ ঘণ্টার বেশি'],
                    'no_handoff' => ['short' => 'No WA Handoff', 'en' => 'Do not move leads to WhatsApp', 'hi' => 'WhatsApp par customers nahi laate', 'bn' => 'হোয়াটসঅ্যাপে ক্রেতা আনি না'],
                ],
            ],
            'q6' => [
                'title' => ['en' => '6. WhatsApp Order / Booking Pain Points', 'hi' => '6. Order & Payment Management', 'bn' => '৬. অর্ডার, বুকিং ও পেমেন্ট সমস্যা'],
                'prompt_product' => [
                    'en' => 'What are your biggest challenges while confirming orders on WhatsApp? (Select all that apply)',
                    'hi' => 'WhatsApp par order confirm karte waqt sabse badi problem kya hoti hai? (1 ya zyada chunein)',
                    'bn' => 'হোয়াটসঅ্যাপে অর্ডার কনফার্ম করতে সবচেয়ে বড় সমস্যা কী হয়? (একাধিক বাছতে পারেন)',
                ],
                'prompt_service' => [
                    'en' => 'What are your biggest challenges managing appointments/bookings on WhatsApp? (Select all that apply)',
                    'hi' => 'Clinic/Service bookings handle karte waqt WhatsApp par sabse badi problem kya hoti hai?',
                    'bn' => 'হোয়াটসঅ্যাপে অ্যাপয়েন্টমেন্ট বা বুকিং সামলাতে সবচেয়ে বড় সমস্যা কী হয়?',
                ],
                'analytics_title' => 'Q6. WhatsApp Pain Points',
                'options_product' => [
                    'repeated_questions' => ['short' => 'Repeated Price Qs', 'en' => 'Repeated price/product questions', 'hi' => 'Repeated product/price enquiries', 'bn' => 'একই দাম/পণ্যের প্রশ্ন বারবার'],
                    'variations_stock' => ['short' => 'Variations & Stock', 'en' => 'Explaining variations & stock', 'hi' => 'Variations aur availability batana', 'bn' => 'ভ্যারিয়েশন ও স্টক জানানো'],
                    'address_details' => ['short' => 'Address Collection', 'en' => 'Collecting address/delivery details', 'hi' => 'Customer details/address collect karna', 'bn' => 'ঠিকানা ও ডেলিভারির তথ্য নেওয়া'],
                    'payment_followup' => ['short' => 'Payment Verification', 'en' => 'Payment verification & follow-ups', 'hi' => 'Payment verification aur follow-ups', 'bn' => 'পেমেন্ট যাচাই ও ফলো-আপ'],
                    'fake_enquiries' => ['short' => 'Fake Enquiries', 'en' => 'Fake / time-pass enquiries', 'hi' => 'Fake / time-pass enquiries', 'bn' => 'ভুয়ো / টাইম-পাস এনকোয়ারি'],
                    'no_problem' => ['short' => 'No Major Problem', 'en' => 'No major problem', 'hi' => 'Koi major problem nahi', 'bn' => 'বড় কোনো সমস্যা নেই'],
                ],
                'options_service' => [
                    'cancellations_noshows' => ['short' => 'Cancellations / No-shows', 'en' => 'Appointment cancellations & no-shows', 'hi' => 'Appointment cancellations aur no-shows', 'bn' => 'অ্যাপয়েন্টমেন্ট বাতিল ও না আসা'],
                    'advance_booking_fee' => ['short' => 'Advance Booking Fee', 'en' => 'Collecting advance booking payments', 'hi' => 'Advance booking payment lena', 'bn' => 'অগ্রিম বুকিং ফি নেওয়া'],
                    'repeated_faq' => ['short' => 'Repeated Fee/Time Qs', 'en' => 'Repeated fee/timing/location FAQs', 'hi' => 'Repeated fee/timing/location sawaal', 'bn' => 'ফি/সময়/ঠিকানা নিয়ে বারবার প্রশ্ন'],
                    'reminders_followup' => ['short' => 'Reminders / Follow-up', 'en' => 'Sending reminders & follow-ups', 'hi' => 'Reminders aur follow-ups bhejna', 'bn' => 'রিমাইন্ডার ও ফলো-আপ পাঠানো'],
                    'no_problem' => ['short' => 'No Major Problem', 'en' => 'No major problem', 'hi' => 'Koi major problem nahi', 'bn' => 'বড় কোনো সমস্যা নেই'],
                ],
            ],
            'q7' => [
                'title' => ['en' => '7. Top 2 Priority Features', 'hi' => '7. Feature Priority', 'bn' => '৭. সবচেয়ে দরকারি ২টি ফিচার'],
                'prompt' => [
                    'en' => 'Which 2 features would be MOST useful for your business right now?',
                    'hi' => 'Inmein se aapke business ke liye sabse useful kaun se 2 features honge?',
                    'bn' => 'এর মধ্যে আপনার ব্যবসার জন্য সবচেয়ে কাজের ২টি ফিচার কোনগুলো?',
                ],
                'analytics_title' => 'Q7. Feature Priority (Top 2)',
                'options' => [
                    'A' => ['short' => 'A: Photo → Post/Reel', 'en' => 'A. Photo to ready-made post/Reel', 'hi' => 'A. Photo se ready-made post/Reel banana', 'bn' => 'A. ছবি থেকে রেডি-মেড পোস্ট/রিল তৈরি'],
                    'B' => ['short' => 'B: IG/FB Auto-Reply', 'en' => 'B. IG/FB comment auto-reply', 'hi' => 'B. IG/FB comments ka automatic reply', 'bn' => 'B. IG/FB কমেন্টের অটোমেটিক উত্তর'],
                    'C' => ['short' => 'C: Auto WA Connect', 'en' => 'C. Auto-connect leads to WhatsApp', 'hi' => 'C. Customers ko auto WhatsApp pe laana', 'bn' => 'C. ক্রেতাকে অটোমেটিক হোয়াটসঅ্যাপে আনা'],
                    'D' => ['short' => 'D: WA Catalogue & Price', 'en' => 'D. WhatsApp catalogue & variations', 'hi' => 'D. WhatsApp par catalogue aur pricing', 'bn' => 'D. হোয়াটসঅ্যাপে ক্যাটালগ ও দাম দেখানো'],
                    'E' => ['short' => 'E: WA Order & Payment', 'en' => 'E. WhatsApp orders & Razorpay payment', 'hi' => 'E. WhatsApp par order aur payment manage', 'bn' => 'E. হোয়াটসঅ্যাপেই অর্ডার ও অনলাইন পেমেন্ট'],
                    'F' => ['short' => 'F: None Useful', 'en' => 'F. None of these are useful', 'hi' => 'F. Inmein se koi useful nahi hai', 'bn' => 'F. এগুলোর কোনোটিই দরকারি নয়'],
                ],
            ],
            'q8' => [
                'title' => ['en' => '8. Existing Automation / Billing Tools', 'hi' => '8. Existing Solutions', 'bn' => '৮. আগে ব্যবহৃত সফটওয়্যার / টুল'],
                'prompt' => [
                    'en' => 'Have you ever used social media automation, WhatsApp automation, or billing/order software?',
                    'hi' => 'Kya aapne kabhi social media/WhatsApp automation ya billing software use kiya hai?',
                    'bn' => 'আপনি কি কখনো সোশ্যাল মিডিয়া/হোয়াটসঅ্যাপ অটোমেশন বা বিলিং সফটওয়্যার ব্যবহার করেছেন?',
                ],
                'analytics_title' => 'Q8. Existing Tool Adoption',
                'options' => [
                    'current' => ['short' => 'Currently Using', 'en' => 'Currently using a tool', 'hi' => 'Currently use karte hain', 'bn' => 'বর্তমানে ব্যবহার করছি'],
                    'past' => ['short' => 'Used Before, Stopped', 'en' => 'Used earlier, stopped now', 'hi' => 'Pehle use kiya, ab nahi', 'bn' => 'আগে করতাম, এখন বন্ধ'],
                    'never' => ['short' => 'Never Used', 'en' => 'Never used any tool', 'hi' => 'Kabhi use nahi kiya', 'bn' => 'কখনো ব্যবহার করিনি'],
                ],
            ],
            'q9' => [
                'title' => ['en' => '9. Monthly Willingness to Pay (INR)', 'hi' => '9. Willingness to Pay', 'bn' => '৯. মাসে কত টাকা দিতে রাজি'],
                'prompt' => [
                    'en' => 'If this app automated content creation & customer orders, what monthly fee would feel comfortable?',
                    'hi' => 'Agar yeh app content aur customer order automate kare, toh monthly kitna pay karna comfortable hoga?',
                    'bn' => 'এই অ্যাপটি যদি কনটেন্ট ও অর্ডার ম্যানেজমেন্ট অটোমেট করে, তবে মাসে কত টাকা দেওয়া আপনার কাছে ঠিক মনে হবে?',
                ],
                'analytics_title' => 'Q9. Monthly Willingness to Pay',
                'midpoints' => [
                    'free_only' => 0,
                    'below_499' => 300,
                    '499_999' => 750,
                    '1000_1999' => 1500,
                    '2000_plus' => 2500,
                ],
                'options' => [
                    'free_only' => ['short' => 'Free Only (₹0)', 'en' => 'Free only (₹0)', 'hi' => 'Sirf free use karna chahenge', 'bn' => 'শুধু ফ্রি হলেই ব্যবহার করব'],
                    'below_499' => ['short' => 'Below ₹499', 'en' => 'Below ₹499 / month', 'hi' => 'Below ₹499', 'bn' => '₹৪৯৯-এর কম'],
                    '499_999' => ['short' => '₹499–₹999', 'en' => '₹499–₹999 / month', 'hi' => '₹499–₹999', 'bn' => '₹৪৯৯–₹৯৯৯'],
                    '1000_1999' => ['short' => '₹1,000–₹1,999', 'en' => '₹1,000–₹1,999 / month', 'hi' => '₹1,000–₹1,999', 'bn' => '₹১,০০০–₹১,৯৯৯'],
                    '2000_plus' => ['short' => '₹2,000+', 'en' => '₹2,000 or more / month', 'hi' => '₹2,000 or more', 'bn' => '₹২,০০০ বা তার বেশি'],
                ],
            ],
            'q10' => [
                'title' => ['en' => '10. Beta Trial Interest', 'hi' => '10. Beta Trial Interest', 'bn' => '১০. বিটা ট্রায়ালে আগ্রহ'],
                'prompt' => [
                    'en' => 'If we launch the beta soon, would you like to try the free trial?',
                    'hi' => 'Agar hum iska beta version launch karein, toh kya aap free trial ke liye interested honge?',
                    'bn' => 'আমরা শীঘ্রই বিটা ভার্সন লঞ্চ করলে আপনি কি ফ্রি ট্রায়ালে আগ্রহী হবেন?',
                ],
                'analytics_title' => 'Q10. Beta Trial Interest',
                'options' => [
                    'yes' => ['short' => 'Yes, Interested', 'en' => 'Yes, interested in free trial', 'hi' => 'Yes, interested', 'bn' => 'হ্যাঁ, আগ্রহী'],
                    'maybe' => ['short' => 'Maybe (Demo First)', 'en' => 'Maybe, want to see demo first', 'hi' => 'Maybe, pehle demo dekhna chahenge', 'bn' => 'হয়তো, আগে ডেমো দেখতে চাই'],
                    'no' => ['short' => 'Not Interested', 'en' => 'Not interested', 'hi' => 'Not interested', 'bn' => 'আগ্রহী নই'],
                ],
            ],
        ];
    }

    public static function shortLabel(string $questionKey, ?string $optionKey, string $track = 'product'): string
    {
        if ($optionKey === null || $optionKey === '') {
            return '—';
        }
        $q = self::questions();
        if ($questionKey === 'q6') {
            $opts = $track === 'service' ? $q['q6']['options_service'] : $q['q6']['options_product'];

            return $opts[$optionKey]['short'] ?? ($q['q6']['options_product'][$optionKey]['short'] ?? ($q['q6']['options_service'][$optionKey]['short'] ?? $optionKey));
        }

        return $q[$questionKey]['options'][$optionKey]['short'] ?? $optionKey;
    }

    public static function categoryShort(?string $category): string
    {
        if ($category === null || $category === '') {
            return 'Other';
        }

        return self::categories()[$category]['short'] ?? $category;
    }

    /**
     * @return array<int, array{en: string, hi: string, bn: string}>
     */
    public static function warmthLevels(): array
    {
        return [
            1 => ['en' => 'Polite', 'hi' => 'Polite', 'bn' => 'ভদ্রতা'],
            2 => ['en' => 'Low', 'hi' => 'Kam', 'bn' => 'কম'],
            3 => ['en' => 'Moderate', 'hi' => 'Theek', 'bn' => 'মাঝারি'],
            4 => ['en' => 'Strong', 'hi' => 'Strong', 'bn' => 'জোরালো'],
            5 => ['en' => 'Urgent', 'hi' => 'Urgent', 'bn' => 'জরুরি'],
        ];
    }

    /**
     * UI strings added on top of the original catalogue (form chrome, edit mode, placeholders).
     *
     * @return array<string, array<string, string>>
     */
    public static function extraUi(): array
    {
        return [
            'en' => [
                'select_placeholder' => 'Select an option',
                'btn_update' => 'Save Changes',
                'edit_notice' => 'Every change you save is recorded with before & after values.',
                'lbl_current_photo' => 'Current proof photo',
                'gps_captured' => 'Location captured',
                'gps_failed' => 'Could not capture location. Please allow location access.',
                'draft_restored' => 'Unsaved draft restored.',
                'q_required' => 'Required',
                'lbl_q6_prompt' => 'Q6 Options',
            ],
            'hi' => [
                'select_placeholder' => 'Option chunein',
                'btn_update' => 'Changes Save Karein',
                'edit_notice' => 'Aapka har change before & after ke saath record hota hai.',
                'lbl_current_photo' => 'Abhi ki proof photo',
                'gps_captured' => 'Location capture ho gayi',
                'gps_failed' => 'Location nahi mili. Location permission allow karein.',
                'draft_restored' => 'Unsaved draft wapas laaya gaya.',
                'q_required' => 'Zaroori',
                'lbl_q6_prompt' => 'Q6 Options',
            ],
            'bn' => [
                'select_placeholder' => 'একটি অপশন বাছুন',
                'btn_update' => 'পরিবর্তন সেভ করুন',
                'edit_notice' => 'আপনার প্রতিটি পরিবর্তন আগের ও পরের মান সহ রেকর্ড হয়।',
                'lbl_current_photo' => 'বর্তমান প্রমাণ ছবি',
                'gps_captured' => 'লোকেশন নেওয়া হয়েছে',
                'gps_failed' => 'লোকেশন পাওয়া যায়নি। লোকেশন অনুমতি দিন।',
                'draft_restored' => 'সেভ না হওয়া ড্রাফট ফিরিয়ে আনা হয়েছে।',
                'q_required' => 'বাধ্যতামূলক',
                'lbl_q6_prompt' => 'Q6 অপশন',
            ],
        ];
    }

    /**
     * Flat key => text dictionaries per language, consumed by the form's live language switch.
     *
     * @return array<string, array<string, string>>
     */
    public static function translations(): array
    {
        $dictionaries = [];
        $ui = self::ui();
        $extra = self::extraUi();

        foreach (array_keys(self::languages()) as $lang) {
            $dict = [];
            foreach (array_merge($ui[$lang], $extra[$lang]) as $key => $text) {
                $dict['ui.'.$key] = $text;
            }
            foreach (self::cities() as $cityKey => $city) {
                $dict['city.'.$cityKey] = $city['label'][$lang];
            }
            foreach (self::categories() as $catKey => $category) {
                $dict['cat.'.$catKey] = $category['label'][$lang];
            }
            foreach (self::warmthLevels() as $score => $labels) {
                $dict['warmth.'.$score] = $labels[$lang];
            }
            foreach (self::questions() as $qKey => $question) {
                foreach (['title', 'prompt', 'prompt_product', 'prompt_service'] as $part) {
                    if (isset($question[$part])) {
                        $dict[$qKey.'.'.$part] = $question[$part][$lang];
                    }
                }
                foreach (['options', 'options_product', 'options_service'] as $set) {
                    foreach ($question[$set] ?? [] as $optKey => $option) {
                        $dict[$qKey.'.opt.'.$optKey] = $option[$lang];
                    }
                }
            }
            $dictionaries[$lang] = $dict;
        }

        return $dictionaries;
    }

    /**
     * Translate a key (as used in translations()) for server-side first render.
     */
    public static function t(string $key, string $lang = 'en'): string
    {
        static $cache = null;
        $cache ??= self::translations();

        return $cache[$lang][$key] ?? $cache['en'][$key] ?? $key;
    }

    /**
     * Human-readable column names (used for edit history, admin detail and CSV headers).
     *
     * @return array<string, string>
     */
    public static function fieldLabels(): array
    {
        return [
            'survey_language' => 'Survey Language',
            'survey_date' => 'Survey Date',
            'business_name' => 'Business Name',
            'owner_name' => 'Owner Name',
            'owner_mobile' => 'Owner Mobile / Landline',
            'business_category' => 'Business Category',
            'q6_track' => 'Q6 Answer Set',
            'city' => 'City',
            'hub_area' => 'Market / Area Hub',
            'eligible_decision_maker' => 'Owner / Decision-Maker Confirmed',
            'q1_channels' => 'Q1. Enquiry Sources',
            'q1_primary' => 'Q1. Top Enquiry Source',
            'q2_last_posted' => 'Q2a. Last Posted',
            'q2_challenges' => 'Q2b. Content Challenges',
            'q3_spend' => 'Q3. Monthly Content Spend',
            'q4_enquiry' => 'Q4. Enquiry Reply Speed',
            'q5_handoff' => 'Q5. Daily WhatsApp Handoff',
            'q6_pain_points' => 'Q6. WhatsApp Pain Points',
            'q7_top_features' => 'Q7. Top 2 Features',
            'q8_status' => 'Q8. Existing Tool Usage',
            'q8_tool_name' => 'Q8. Tool Name',
            'q8_gap' => 'Q8. Biggest Gap',
            'q9_wtp' => 'Q9. Willingness to Pay',
            'q10_beta' => 'Q10. Beta Trial Interest',
            'beta_whatsapp_consent' => 'WhatsApp Update Consent',
            'beta_whatsapp_number' => 'Alternate WhatsApp Number',
            'warmth_score' => 'Warmth Score',
            'customer_quote' => 'Customer Quote',
            'proof_photo_path' => 'Proof Photo',
            'gps_lat' => 'GPS Latitude',
            'gps_lng' => 'GPS Longitude',
            'gps_accuracy' => 'GPS Accuracy (m)',
        ];
    }

    /**
     * Map a stored column value to a readable English label.
     */
    public static function formatValue(string $field, mixed $value, ?string $track = 'product'): string
    {
        if ($value === null || $value === '' || $value === []) {
            return '—';
        }

        if (is_array($value)) {
            return collect($value)->map(fn (mixed $item): string => self::formatValue($field, $item, $track))->implode(', ');
        }

        if (is_bool($value)) {
            return $value ? 'Yes' : 'No';
        }

        $questionMap = [
            'q1_channels' => 'q1', 'q1_primary' => 'q1', 'q2_last_posted' => 'q2_last', 'q2_challenges' => 'q2_challenges',
            'q3_spend' => 'q3', 'q4_enquiry' => 'q4', 'q5_handoff' => 'q5', 'q6_pain_points' => 'q6',
            'q7_top_features' => 'q7', 'q8_status' => 'q8', 'q9_wtp' => 'q9', 'q10_beta' => 'q10',
        ];

        return match (true) {
            isset($questionMap[$field]) => self::shortLabel($questionMap[$field], (string) $value, $track ?? 'product'),
            $field === 'business_category' => self::categoryShort((string) $value),
            $field === 'survey_language' => self::languages()[$value]['label'] ?? (string) $value,
            $field === 'q6_track' => $value === 'service' ? 'Clinic / Service' : 'Product / Retail',
            $field === 'warmth_score' => $value.' – '.(self::warmthLevels()[(int) $value]['en'] ?? ''),
            $field === 'proof_photo_path' => 'Photo uploaded',
            in_array($field, ['eligible_decision_maker', 'beta_whatsapp_consent'], true) => ((bool) $value) ? 'Yes' : 'No',
            default => (string) $value,
        };
    }
}

<?php

namespace Database\Seeders;

use App\Models\ChatKnowledge;
use Illuminate\Database\Seeder;

class ChatKnowledgeSeeder extends Seeder
{
    public function run(): void
    {
        $entries = [
            // ── FAQs ──────────────────────────────────────────────────────
            [
                'type'     => 'faq',
                'title'    => 'Where is NP Dental Clinic located?',
                'keywords' => 'location, address, where, find us, directions, академик, йордан, трифонов, адрес, намерете ни, Sofia, entrance, ground floor',
                'content'  => 'NP Dental Clinic is located at Akademik Yordan Trifonov 6A, entrance B, ground floor, Sofia, Bulgaria (opposite My Pilates Reformer). Contact us for directions or to book your appointment.',
                'priority' => 10,
            ],
            [
                'type'     => 'faq',
                'title'    => 'What are your opening hours?',
                'keywords' => 'hours, open, opening, times, schedule, working hours, работно, часове, работно време, weekend, sunday',
                'content'  => 'We are open every day Monday to Sunday from 8:00 to 20:00. No days off — you can visit us 7 days a week. Contact us on WhatsApp to confirm your preferred time slot.',
                'priority' => 9,
            ],
            [
                'type'     => 'faq',
                'title'    => 'Do you accept NHS patients?',
                'keywords' => 'NHS, national health service, insurance, free, NHS patient',
                'content'  => 'NP Dental Clinic is a private dental clinic. We do not currently accept NHS patients. We offer competitive private pricing and flexible payment options.',
                'priority' => 8,
            ],
            [
                'type'     => 'faq',
                'title'    => 'How do I book an appointment?',
                'keywords' => 'book, appointment, schedule, reserve, запис, час, резервация',
                'content'  => 'You can book an appointment by contacting us on WhatsApp, calling our clinic directly, or using the contact form on our website. We typically respond within a few hours.',
                'priority' => 10,
            ],
            [
                'type'     => 'faq',
                'title'    => 'Do you offer emergency dental appointments?',
                'keywords' => 'emergency, urgent, pain, toothache, broken, спешно, зъбобол, болка',
                'content'  => 'Yes, we prioritise emergency dental cases. If you are in pain or have an urgent dental issue, please contact us on WhatsApp immediately and we will do our best to see you the same day.',
                'priority' => 10,
            ],
            [
                'type'     => 'faq',
                'title'    => 'Contact details — phone, email, hours',
                'keywords' => 'phone, email, contact, call, telephone, hours, open, number, обадете, телефон, работно',
                'content'  => 'You can reach NP Dental Clinic through the following channels:
Phone / WhatsApp: +359 887 570020
Email: info@npdentalclinic.com
Address: Akademik Yordan Trifonov 6A, entrance B, ground floor, Sofia, Bulgaria
Working hours: Monday to Sunday, 08:00 to 20:00 (7 days a week).',
                'priority' => 10,
            ],
            [
                'type'     => 'faq',
                'title'    => 'About NP Dental Clinic and our team',
                'keywords' => 'about, team, doctor, dentist, experience, qualifications, specialist, dr, кичукова, атип, хирург, екип, лекар, oral surgery, surgeon, manager, clinic manager, николай, karaGanev, Nikolay',
                'content'  => 'NP Dental Clinic is a modern private dental practice in Sofia, Bulgaria. Our team includes:

Dr. Pavlina Kichukova — Lead dentist with over 15 years of experience, known for her professionalism, personalised care, and attention to detail.
Dr. Ali Atip — Oral surgery specialist, responsible for implant placements, extractions, and all surgical procedures.
Nikolay Karaganev — Clinic Manager. You can reach Nikolay directly on +359 878 106603.

Our team covers all dental disciplines using the latest technology and modern treatment methods. We are open 7 days a week from 8:00 to 20:00.

The clinic welcomes patients of all ages and also accepts Bulgarian National Health Insurance (NZOK) for local patients.',
                'priority' => 7,
            ],

            // ── Services ─────────────────────────────────────────────────
            [
                'type'     => 'service',
                'title'    => 'Dental Implants',
                'keywords' => 'implant, implants, missing tooth, missing teeth, permanent, swiss, зъбен имплант, импланти, швейцарски, warranty, guarantee, lifetime, гаранция, доживотна',
                'content'  => 'We use Swiss dental implants — the highest quality available. The implant includes the crown at no extra cost. Treatment is structured across 3 visits on 3 consecutive days:
Visit 1: Implant placement
Visit 2: Crown impression (taking the measurement for the crown)
Visit 3: Crown placement
Alternatively, all stages can be completed in 2 visits with a 6-day stay in Sofia.
Price: price on request (written quote in EUR) per implant (crown included).
Hotel and airport transfer are included for international patients — you only pay for your flights. Success rates exceed 95%.
Warranty: Our Swiss dental implants come with a lifetime guarantee. If the implant fails for any structural reason, we will replace it at no cost to you.',
                'priority' => 9,
            ],
            [
                'type'     => 'service',
                'title'    => 'Dental Veneers',
                'keywords' => 'veneer, veneers, porcelain, zirconia, cosmetic, smile, фасети, фасета, козметика, циркон',
                'content'  => 'We offer zirconia veneers and crowns — the most durable and natural-looking option available. Zirconia veneer or crown: price on request (written quote in EUR) per tooth. Metal-ceramic crown: price on request (written quote in EUR).
Treatment is completed across 3 visits on 3 consecutive days. Hotel and airport transfer included for international patients. Veneers last 15+ years with proper care.',
                'priority' => 8,
            ],
            [
                'type'     => 'service',
                'title'    => 'Teeth Whitening',
                'keywords' => 'whitening, bleaching, white teeth, bright, избелване, бели зъби, офис, домашно',
                'content'  => 'We offer two professional whitening options:
In-clinic (office) whitening: price on request (written quote in EUR). Completed in the chair, results visible immediately, 4-8 shades lighter.
Home whitening kit: price on request (written quote in EUR). Custom trays with professional-grade gel for whitening at your own pace.
Treatment fits within the 3-visit 3-day package. Hotel and airport transfer included for international patients.',
                'priority' => 7,
            ],
            [
                'type'     => 'service',
                'title'    => 'General Dentistry',
                'keywords' => 'check-up, checkup, filling, fillings, cleaning, extraction, scale, polish, root canal, преглед, пломба, почистване, канал',
                'content'  => 'Our general dentistry services and prices (in GBP):
Examination: price on request (written quote in EUR) | Emergency examination: price on request (written quote in EUR)
Filling: price on request (written quote in EUR) | Front tooth bonding: price on request (written quote in EUR)
Root canal (single root): price on request (written quote in EUR) | Multi-root: price on request (written quote in EUR)
Scale and polish: price on request (written quote in EUR) | Air polishing: price on request (written quote in EUR)
Tooth extraction (single root): price on request (written quote in EUR) | Molar: price on request (written quote in EUR) | Wisdom tooth: price on request (written quote in EUR)
Sealant: price on request (written quote in EUR) | Laser canal treatment: price on request (written quote in EUR)
Examinations are scheduled to fit your travel days. Hotel and airport transfer included for international patients.',
                'priority' => 6,
            ],
            [
                'type'     => 'service',
                'title'    => 'Clear Aligners and Orthodontics',
                'keywords' => 'braces, invisalign, aligners, straighten, alignment, crooked, orthodontic, myobrace, скоби, алайнери, изправяне, ортодонтия',
                'content'  => 'We offer clear aligners (similar to Invisalign) and Myobrace trainers for both adults and children.
Clear aligners: price on request (written quote in EUR) depending on complexity. Virtually invisible, removable, comfortable.
Myobrace trainer (adults): price on request (written quote in EUR) | Myobrace trainer (children): price on request (written quote in EUR).
Orthodontic consultation: price on request (written quote in EUR).
Treatment timelines vary — initial assessment and fitting are completed during your visit to Sofia.',
                'priority' => 7,
            ],
            [
                'type'     => 'service',
                'title'    => 'Laser dentistry',
                'keywords' => 'laser, laser dentistry, painless, gum, лазер, лазерна, венци, безболезнено',
                'content'  => 'We offer laser dentistry for gum treatment and precise dental procedures. Laser treatment is minimally invasive, virtually painless, and allows faster healing compared to traditional methods. Laser root canal treatment is available at price on request (written quote in EUR) per canal.',
                'priority' => 6,
            ],
            [
                'type'     => 'service',
                'title'    => 'Pediatric dentistry',
                'keywords' => 'child, children, kids, pediatric, baby teeth, milk teeth, детска, деца, млечни зъби',
                'content'  => 'We provide gentle dental care for children of all ages. Our team specialises in making children comfortable and building good oral hygiene habits from an early age. Services include check-ups, milk tooth fillings (price on request (written quote in EUR)), milk tooth extraction (price on request (written quote in EUR)), sealants (price on request (written quote in EUR)), and Myobrace orthodontic trainers for children (price on request (written quote in EUR)). We also offer pediatric orthodontics.',
                'priority' => 5,
            ],
            [
                'type'     => 'service',
                'title'    => 'Prosthetics — crowns, bridges and dentures',
                'keywords' => 'crown, crowns, bridge, denture, prosthetic, proteza, коронка, мост, протеза, протетика',
                'content'  => 'Our prosthetic services and prices (in GBP):
Zirconia crown or veneer: price on request (written quote in EUR)
Metal-ceramic crown: price on request (written quote in EUR)
Temporary plastic crown: price on request (written quote in EUR)
Removing old crown: price on request (written quote in EUR)
Standard denture: price on request (written quote in EUR)
Silicone flexible denture: price on request (written quote in EUR)
Partial silicone denture (up to 3 teeth): price on request (written quote in EUR)
Inlay: price on request (written quote in EUR) | Onlay: price on request (written quote in EUR) | Overlay: price on request (written quote in EUR) | Pinlay: price on request (written quote in EUR)
All work is completed during your 3-day visit. Hotel and airport transfer included.',
                'priority' => 8,
            ],
            [
                'type'     => 'service',
                'title'    => 'Travel package — hotel and airport transfer included',
                'keywords' => 'travel, trip, visit, hotel, transfer, airport, international, flights, abroad, package, itinerary, how many times, visits, trips',
                'content'  => 'NP Dental Clinic offers a full travel package for international patients.

For implant treatments, patients typically need to make 2-3 separate trips to Bulgaria:
- First trip: implant placement (the implant is placed in the jaw and needs time to heal and integrate with the bone — this usually takes 3 to 4 months)
- Second trip: measurements for the crown are taken once the implant has fully integrated
- Third trip: the final crown is fitted and the treatment is complete

For other procedures such as veneers, crowns, whitening or orthodontics, all steps can often be completed within one trip, structured over consecutive days.

On every trip the clinic provides:
- Hotel accommodation fully covered
- Complimentary airport-to-hotel transfer
- Appointments scheduled around your flight arrival and departure times

You only need to book and pay for your own plane tickets — we handle the rest. Contact us on WhatsApp with your travel dates and we will plan the full itinerary for you.',
                'priority' => 10,
            ],

            // ── Pricing ──────────────────────────────────────────────────
            [
                'type'     => 'pricing',
                'title'    => 'Pricing overview',
                'keywords' => 'price, prices, cost, how much, fee, rates, цена, цени, колко, тарифа, pricing list',
                'content'  => 'All prices are in GBP. Hotel and airport transfer are included for international patients — you only pay for flights.

EXAMINATIONS & CONSULTATIONS
Standard examination: price on request (written quote in EUR)
Emergency examination: price on request (written quote in EUR)
Exam + consultation + scan reading (oral surgeon): price on request (written quote in EUR)
Orthodontic examination: price on request (written quote in EUR)

IMPLANTOLOGY
Swiss implants (crown included): price on request (written quote in EUR)

PROSTHETICS (CROWNS & DENTURES)
Zirconia crown or veneer: price on request (written quote in EUR)
Metal-ceramic crown: price on request (written quote in EUR)
Temporary plastic crown: price on request (written quote in EUR)
Crown removal: price on request (written quote in EUR)
Standard denture: price on request (written quote in EUR)
Silicone flexible denture: price on request (written quote in EUR)
Partial silicone denture (up to 3 teeth): price on request (written quote in EUR)
Inlay/Onlay/Overlay/Pinlay: price on request (written quote in EUR)

CONSERVATIVE DENTISTRY
Filling: price on request (written quote in EUR)
Front tooth bonding: price on request (written quote in EUR)
Baby tooth filling: price on request (written quote in EUR)
Anesthesia: price on request (written quote in EUR)
Root canal single-root (pulpitis): price on request (written quote in EUR)
Root canal multi-root (pulpitis): price on request (written quote in EUR)
Per canal treatment: price on request (written quote in EUR)
Calcium hydroxide (CA-OH2) application: price on request (written quote in EUR)
Icon therapy (early decay): price on request (written quote in EUR)
Laser root canal processing: price on request (written quote in EUR)

ORAL SURGERY
Single-root extraction: price on request (written quote in EUR)
Molar extraction: price on request (written quote in EUR)
Wisdom tooth extraction: price on request (written quote in EUR)
Baby tooth extraction: price on request (written quote in EUR)

PREVENTION & WHITENING
Scale and polish (tartar removal): price on request (written quote in EUR)
Air polishing (soda): price on request (written quote in EUR)
Aqua Care polishing: price on request (written quote in EUR)
Professional oral hygiene: price on request (written quote in EUR)
Sealant: price on request (written quote in EUR)
Home whitening kit: price on request (written quote in EUR)
In-clinic (office) whitening: price on request (written quote in EUR)

ORTHODONTICS
Clear aligners: price on request (written quote in EUR)
Myobrace trainer (adults): price on request (written quote in EUR) per phase
Myobrace trainer (children): price on request (written quote in EUR) per phase

OTHER
Bruxism (night guard) splint: price on request (written quote in EUR)
Tooth splinting: price on request (written quote in EUR)
Segmental X-ray: price on request (written quote in EUR)
X-ray + reading (consultation): price on request (written quote in EUR)

For a personalised quote contact us on WhatsApp.',
                'priority' => 10,
            ],
            [
                'type'     => 'pricing',
                'title'    => 'Full dental price list — all services in GBP',
                'keywords' => 'full price list, all prices, complete prices, pricelist, tariff, scale, examine, extraction, root canal, filling, implant, crown, veneer, denture, whitening, aligner, splint, sealant, x-ray, xray, canal, pulpitis, icon, aqua, tartar, calcium, bruxism, splinting, myobrace, пълна ценова листа, всички цени',
                'content'  => 'Complete NP Dental Clinic price list — all prices in GBP.

Examinations: Standard price on request (written quote in EUR) | Emergency price on request (written quote in EUR) | Surgeon consultation + scan price on request (written quote in EUR) | Orthodontic price on request (written quote in EUR)
Implants: Swiss implant with crown price on request (written quote in EUR)
Crowns & Veneers: Zirconia price on request (written quote in EUR) | Metal-ceramic price on request (written quote in EUR) | Temporary price on request (written quote in EUR) | Crown removal price on request (written quote in EUR)
Dentures: Standard price on request (written quote in EUR) | Silicone price on request (written quote in EUR) | Partial silicone (up to 3 teeth) price on request (written quote in EUR)
Inlays/Onlays: Inlay price on request (written quote in EUR) | Onlay price on request (written quote in EUR) | Overlay price on request (written quote in EUR) | Pinlay price on request (written quote in EUR)
Fillings: price on request (written quote in EUR) | Front bonding price on request (written quote in EUR) | Baby tooth price on request (written quote in EUR) | Anesthesia price on request (written quote in EUR)
Root canals: Single-root price on request (written quote in EUR) | Multi-root price on request (written quote in EUR) | Per canal price on request (written quote in EUR) | Laser canal price on request (written quote in EUR) | Icon therapy price on request (written quote in EUR) | CA-OH2 price on request (written quote in EUR)
Extractions: Single-root price on request (written quote in EUR) | Molar price on request (written quote in EUR) | Wisdom tooth price on request (written quote in EUR) | Baby tooth price on request (written quote in EUR)
Cleaning & Whitening: Scale & polish price on request (written quote in EUR) | Air polish price on request (written quote in EUR) | Aqua Care price on request (written quote in EUR) | Hygiene price on request (written quote in EUR) | Sealant price on request (written quote in EUR) | Home whitening price on request (written quote in EUR) | In-clinic whitening price on request (written quote in EUR)
Orthodontics: Clear aligners price on request (written quote in EUR) | Myobrace adult price on request (written quote in EUR)/phase | Myobrace child price on request (written quote in EUR)/phase
Other: Night guard price on request (written quote in EUR) | Tooth splinting price on request (written quote in EUR) | X-ray price on request (written quote in EUR) | X-ray + reading price on request (written quote in EUR)',
                'priority' => 10,
            ],
            [
                'type'     => 'pricing',
                'title'    => 'Payment plans and finance',
                'keywords' => 'finance, payment plan, monthly, installment, spread, pay monthly, разсрочено, вноски',
                'content'  => 'We offer flexible 0% interest payment plans for treatments over price on request (written quote in EUR) allowing you to spread the cost over 6 to 24 months. The package for international patients includes hotel for 3 nights and airport-to-hotel transfer — plane tickets are the only travel cost you cover. Ask us on WhatsApp for a full cost breakdown and finance options.',
                'priority' => 8,
            ],

            // ── Case Studies ─────────────────────────────────────────────
            [
                'type'     => 'case_study',
                'title'    => 'Full smile makeover with veneers and whitening',
                'keywords' => 'smile makeover, transformation, before after, full smile, case',
                'content'  => 'A patient came to us with discoloured and chipped front teeth affecting their confidence. We combined professional whitening and 6 porcelain veneers to create a natural, bright smile. The patient described the result as "life-changing".',
                'priority' => 5,
            ],
            [
                'type'     => 'case_study',
                'title'    => 'Same-day emergency implant consultation',
                'keywords' => 'emergency implant, same day, broken tooth, trauma',
                'content'  => 'A patient arrived with a fractured tooth following an accident. We performed an emergency extraction and placed a temporary solution the same day, followed by a titanium implant and permanent crown over the following months.',
                'priority' => 5,
            ],
        ];

        foreach ($entries as $entry) {
            ChatKnowledge::updateOrCreate(
                ['title' => $entry['title']],
                array_merge($entry, ['is_active' => true])
            );
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\ContentBlock;
use Illuminate\Database\Seeder;

/**
 * The wording that used to be hard coded in the templates.
 *
 * Keys and labels live in code; administrators only change the value. Running
 * this seeder again restores the original wording without touching keys, so it
 * is safe on an existing site - but it will overwrite edited values, so it is
 * not part of DatabaseSeeder.
 */
class ContentBlockSeeder extends Seeder
{
    public function run(): void
    {
        foreach (self::blocks() as $index => $block) {
            ContentBlock::updateOrCreate(
                ['key' => $block['key']],
                [
                    'label' => $block['label'],
                    'group' => $block['group'],
                    'type' => $block['type'],
                    'value' => $block['value'],
                    'sort_order' => $index,
                ]
            );
        }
    }

    /**
     * @return array<int, array{key: string, label: string, group: string, type: string, value: string}>
     */
    public static function blocks(): array
    {
        return [
            // ---------------- Home page ----------------
            ['key' => 'home.about.kicker', 'label' => 'Home: About heading (small label)', 'group' => 'Home page', 'type' => 'text', 'value' => 'About HOCAN'],
            ['key' => 'home.about.title', 'label' => 'Home: About heading', 'group' => 'Home page', 'type' => 'text', 'value' => 'A girl-centered organization built around protection, healing, and dignity.'],
            ['key' => 'home.programs.kicker', 'label' => 'Home: Programmes heading (small label)', 'group' => 'Home page', 'type' => 'text', 'value' => 'What we do'],
            ['key' => 'home.programs.title', 'label' => 'Home: Programmes heading', 'group' => 'Home page', 'type' => 'text', 'value' => 'Programs designed around rescue, recovery, and empowerment.'],
            ['key' => 'home.rescue.kicker', 'label' => 'Home: Protection band (small label)', 'group' => 'Home page', 'type' => 'text', 'value' => 'Protection response'],
            ['key' => 'home.rescue.title', 'label' => 'Home: Protection band heading', 'group' => 'Home page', 'type' => 'text', 'value' => 'A safe pathway for girls who need urgent care.'],
            ['key' => 'home.news.kicker', 'label' => 'Home: News heading (small label)', 'group' => 'Home page', 'type' => 'text', 'value' => "What's happening"],
            ['key' => 'home.news.title', 'label' => 'Home: News heading', 'group' => 'Home page', 'type' => 'text', 'value' => 'Recent activities and stories of transformation.'],

            // ---------------- About page ----------------
            ['key' => 'about.hero.title', 'label' => 'About: page heading', 'group' => 'About page', 'type' => 'text', 'value' => 'The voice of disadvantaged children, especially young girls and women at risk.'],
            ['key' => 'about.hero.intro', 'label' => 'About: introduction under the heading', 'group' => 'About page', 'type' => 'textarea', 'value' => 'HOCAN is a registered Community-Based Organization in Nakuru City working in children’s rights advocacy, SGBV prevention, and outreach to street children and families.'],
            ['key' => 'about.who.kicker', 'label' => 'About: Who we are (small label)', 'group' => 'About page', 'type' => 'text', 'value' => 'Who we are'],
            ['key' => 'about.who.title', 'label' => 'About: Who we are heading', 'group' => 'About page', 'type' => 'text', 'value' => 'A community organization built for advocacy, protection, and hope.'],
            ['key' => 'about.who.body', 'label' => 'About: Who we are text', 'group' => 'About page', 'type' => 'richtext', 'value' => '<p>We are a registered Community Based Organization based in Nakuru City. HOCAN is involved in advocacy of children’s rights, sensitizing the community on Sexual and Gender Based Violence prevention, and outreach to street children and families.</p><p>Our work centers girls, women, survivors, children, and families who need protection, dignity, and a renewed chance at life.</p>'],
            ['key' => 'about.mission.kicker', 'label' => 'About: Mission (small label)', 'group' => 'About page', 'type' => 'text', 'value' => 'Mission'],
            ['key' => 'about.mission.title', 'label' => 'About: Mission statement heading', 'group' => 'About page', 'type' => 'text', 'value' => 'To bring hope to the abused, neglected, and abandoned.'],
            ['key' => 'about.mission.body', 'label' => 'About: Mission text', 'group' => 'About page', 'type' => 'richtext', 'value' => '<p>HOCAN endeavors to be the voice of disadvantaged children, especially young girls and women who are more at risk, while empowering communities. We aspire to bring hope to those that are abused, neglected, and abandoned and to give them a new lease on life.</p>'],
            ['key' => 'about.values.kicker', 'label' => 'About: Core values (small label)', 'group' => 'About page', 'type' => 'text', 'value' => 'Core values'],
            ['key' => 'about.values.title', 'label' => 'About: Core values heading', 'group' => 'About page', 'type' => 'text', 'value' => 'The principles guiding HOCAN’s service.'],
            ['key' => 'about.value1.title', 'label' => 'About: value 1 title', 'group' => 'About page', 'type' => 'text', 'value' => 'Respect for Diversity'],
            ['key' => 'about.value1.body', 'label' => 'About: value 1 text', 'group' => 'About page', 'type' => 'textarea', 'value' => 'HOCAN is sensitive to and respects human diversity including culture, politics, sex, religion, class, nationality, gender, race, age, and disability.'],
            ['key' => 'about.value2.title', 'label' => 'About: value 2 title', 'group' => 'About page', 'type' => 'text', 'value' => 'Professionalism'],
            ['key' => 'about.value2.body', 'label' => 'About: value 2 text', 'group' => 'About page', 'type' => 'textarea', 'value' => 'HOCAN upholds professional ethics, pursues excellent execution of responsibilities, and is results oriented in service delivery to survivors.'],
            ['key' => 'about.value3.title', 'label' => 'About: value 3 title', 'group' => 'About page', 'type' => 'text', 'value' => 'Teamwork'],
            ['key' => 'about.value3.body', 'label' => 'About: value 3 text', 'group' => 'About page', 'type' => 'textarea', 'value' => 'We encourage a synergistic way of operation, with each person working toward a common goal and bringing out the best in one another.'],
            ['key' => 'about.ceo.kicker', 'label' => 'About: Leadership (small label)', 'group' => 'About page', 'type' => 'text', 'value' => 'Leadership'],
            ['key' => 'about.ceo.title', 'label' => 'About: CEO section heading', 'group' => 'About page', 'type' => 'text', 'value' => 'A Word From The CEO'],
            ['key' => 'about.ceo.quote', 'label' => 'About: CEO quotation', 'group' => 'About page', 'type' => 'textarea', 'value' => 'Every child deserves a voice, a safe place to grow, and an opportunity to thrive. Protecting their dignity isn’t just our mission—it is how we rebuild the future of our community.'],
            ['key' => 'about.ceo.name', 'label' => 'About: CEO name or title', 'group' => 'About page', 'type' => 'text', 'value' => 'Executive Director & CEO'],
            ['key' => 'about.ceo.org', 'label' => 'About: CEO organisation line', 'group' => 'About page', 'type' => 'text', 'value' => 'Hosanna Child Advocacy Network'],
            ['key' => 'about.board.kicker', 'label' => 'About: Board section (small label)', 'group' => 'About page', 'type' => 'text', 'value' => 'Governance'],
            ['key' => 'about.board.title', 'label' => 'About: Board section heading', 'group' => 'About page', 'type' => 'text', 'value' => 'Board of Directors'],
            ['key' => 'about.board.intro', 'label' => 'About: Board introduction (optional)', 'group' => 'About page', 'type' => 'textarea', 'value' => ''],

            // ---------------- Contact page ----------------
            ['key' => 'contact.hero.title', 'label' => 'Contact: page heading', 'group' => 'Contact page', 'type' => 'text', 'value' => 'Contact us and together let’s make a difference.'],
            ['key' => 'contact.hero.intro', 'label' => 'Contact: introduction under the heading', 'group' => 'Contact page', 'type' => 'textarea', 'value' => 'Reach HOCAN’s country office for child protection, SGBV rescue, partnerships, donations, and general inquiries.'],
            ['key' => 'contact.office.title', 'label' => 'Contact: office heading', 'group' => 'Contact page', 'type' => 'text', 'value' => 'Nakuru, Kenya'],

            // ---------------- Donation page ----------------
            ['key' => 'donate.hero.title', 'label' => 'Donate: page heading', 'group' => 'Donation page', 'type' => 'text', 'value' => 'Help protect a girl today and rebuild a future tomorrow.'],
            ['key' => 'donate.funds.options', 'label' => 'Donate: fund list (one per line)', 'group' => 'Donation page', 'type' => 'textarea', 'value' => "Where it is needed most\nEmergency shelter\nEducation support\nSGBV Rescue Centre\nCommunity outreach"],
            ['key' => 'donate.mpesa.paybill', 'label' => 'Donate: M-Pesa Paybill number', 'group' => 'Donation page', 'type' => 'text', 'value' => '4009793'],
            ['key' => 'donate.mpesa.account', 'label' => 'Donate: M-Pesa Paybill account number', 'group' => 'Donation page', 'type' => 'text', 'value' => 'HOCAN'],

            // ---------------- News gallery ----------------
            ['key' => 'news.gallery.kicker', 'label' => 'News: gallery small label', 'group' => 'News page', 'type' => 'text', 'value' => 'Photo gallery'],
            ['key' => 'news.gallery.title', 'label' => 'News: gallery heading', 'group' => 'News page', 'type' => 'text', 'value' => 'Gallery'],
            ['key' => 'news.gallery.intro', 'label' => 'News: gallery introduction (optional)', 'group' => 'News page', 'type' => 'textarea', 'value' => ''],
        ];
    }
}

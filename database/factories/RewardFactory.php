<?php

namespace Database\Factories;

use App\Models\Reward;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reward>
 */
class RewardFactory extends Factory
{
    /**
     * صور من مواقع العلامات أو الجامعات أو المطاعم الرسمية (لا صور مخزنة عامة عشوائية).
     *
     * @var list<array{title: string, description: string, points_cost: int, image: string}>
     */
    private const REWARDS = [
        [
            'title' => 'رصيد برنامج زين للمكافآت (زين الأردن)',
            'description' => 'استبدل نقاطك برصيد أو باقات ودقائق لدى زين حسب شروط البرنامج المعتمدة.',
            'points_cost' => 395,
            'image' => 'https://marcopolis.net/wp-content/uploads/kuwait_report/2017/companies/zain-kuwait.jpg',
        ],
        [
            'title' => 'رصيد نقاط أمنية (Umniah Points)',
            'description' => 'رصيد أو مزايا أمنية بيانات ودقائق وعروض شركاء وفق سياسة البرنامج المعتمدة.',
            'points_cost' => 385,
            'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQLzUYiT26V2YAttNNPPhU8nPMj00SYLyfrEA&s',
        ],
        [
            'title' => 'رصيد أورانج بوينتس (Orange Jordan)',
            'description' => 'رصيد وبيانات وعروض أورانج وشركائه في الأردن حسب قواعد أورانج بوينتس.',
            'points_cost' => 390,
            'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRoRif5jllryu76Pk3Lq5hw2QadcL1FVubIzQ&s',
        ],
        [
            'title' => 'كوبون طلبات على طلبات (Talabat Jordan)',
            'description' => 'خصم على توصيل طعام عبر طلبات ضمن المناطق المخدومة وشروط العرض.',
            'points_cost' => 340,
            'image' => 'https://www.talabat.com/assets/images/Tlogo-500.png',
        ],
        [
            'title' => 'رصيد كريم كاش (Careem Jordan)',
            'description' => 'رصيد رحلات كريم عبر كريم كاش أو رمز ترويجي صالح في الأردن.',
            'points_cost' => 365,
            'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ8vdgCl892Mr-Iv18NG0Wj-mtOrmHyeS8XHQ&s',
        ],
        [
            'title' => 'قسيمة كارفور الأردن (هايبر أو أونلاين)',
            'description' => 'قسيمة تسوق في فروع كارفور أو أونلاين حسب قيمتها وشروط الاستخدام المعتمدة.',
            'points_cost' => 445,
            'image' => 'https://raw.githubusercontent.com/simple-icons/simple-icons/develop/icons/carrefour.svg',
        ],
        [
            'title' => 'وجبة أو عرض من شاورمر (الأردن)',
            'description' => 'خصم على وجبة شاورمر في فروع المملكة حسب عروض الفرع الحالية.',
            'points_cost' => 310,
            'image' => 'https://webordfrontdoor-g0c4anayhqexabcx.a01.azurefd.net/content/images/logo.svg',
        ],
        [
            'title' => 'وجبة فطور أو غداء من مطعم هاشم (وسط البلد · عمّان)',
            'description' => 'خصم على حمص وفلافل من هاشم قرب المسجد الحسيني حسب سياسة الفرع.',
            'points_cost' => 300,
            'image' => 'https://static1.squarespace.com/static/5ded6dfaa8313b70e3bdf55b/t/68f756a22994931304874ec4/1761040034721/Artboard+1.png',
        ],
        [
            'title' => 'حلويات أو قسم من مطابخ جعبة (Jabri)',
            'description' => 'قسيمة على حلويات جعبة في فروع عمّان المعتمدة ضمن رصيد العرض والشروط.',
            'points_cost' => 355,
            'image' => 'https://www.jabri.com.jo/sites/default/files/jabri_en_red.png',
        ],
        [
            'title' => 'وجبة أو مشروبات من بوكس كوفي · عمّان (Books@cafe)',
            'description' => 'خصم قهوة أو وجبة خفيفة في بوكس كوفي جبل عمّان حسب التوفر.',
            'points_cost' => 325,
            'image' => 'https://booksatcafe.com/cdn/shop/files/Layer_1_2e4c40aa-c3c0-40ac-9cd2-3dd25413dfa4_600x600.png?v=1644758265',
        ],
        [
            'title' => 'Explore Jordan — رحلات أو عروض سياحة داخلية (Royal Jordanian)',
            'description' => 'خصم أو قسيمة لسياحة داخلية مع عروض الملكية الأردنية حسب الموسم والوجهة.',
            'points_cost' => 620,
            'image' => 'https://www.rj.com/-/media/explore-jordan/logos-and-banners/explore-jordan-logo-final.png?rev=da477163433148ee99eb846ebca802e4',
        ],
        [
            'title' => 'ندوة أو محاضرة مفتوحة — جامعة الأردن',
            'description' => 'ندوة أو محاضرة مفتوحة في حرم جامعة الأردن حسب جدول البوابة الرسمي.',
            'points_cost' => 920,
            'image' => 'https://upload.wikimedia.org/wikipedia/commons/3/36/University_of_Jordan_Logo.svg',
        ],
        [
            'title' => 'ندوة أو يوم علمي — جامعة اليرموك (إربد)',
            'description' => 'يوم علمي أو فعالية في اليرموك بإربد حسب إعلان الكلية الرسمي.',
            'points_cost' => 900,
            'image' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSqu6PQs-wuMycPo6eE7UHEhHFVuwv0OGPLJA&s',
        ],
        [
            'title' => 'ورشة أو يوم تعريفي — جامعة العلوم والتكنولوجيا (إربد)',
            'description' => 'ورشة أو يوم مفتوح في جست بالرمثا وفق إعلان بوابة الجامعة الرسمية.',
            'points_cost' => 880,
            'image' => 'https://www.just.edu.jo/assets/just2022/images/just_logo.png',
        ],
        [
            'title' => 'محاضرة أو معرض تقني — جامعة الأميرة سمية للتكنولوجيا (عمّان)',
            'description' => 'محاضرة أو معرض تقني في سمية قرية المعرفة حسب جدول الموقع الرسمي.',
            'points_cost' => 890,
            'image' => 'https://www.psut.edu.jo/uploads/2022/02/psut-logo.jpg',
        ],
    ];

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $reward = fake()->unique()->randomElement(self::REWARDS);

        return [
            'title' => $reward['title'],
            'description' => $reward['description'],
            'image' => $reward['image'],
            'points_cost' => $reward['points_cost'],
        ];
    }
}

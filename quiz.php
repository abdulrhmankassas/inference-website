<?php
// ملف: quiz.php — اختبار قصير عن مصطلح Inference
// التصحيح يتم في PHP على الخادم، فلا تظهر الإجابات الصحيحة في صفحة المستخدم قبل الإرسال.
require_once __DIR__ . '/includes/functions.php'; // الدوال المشتركة (e و csrf_check ...)

// ===== الأسئلة: مصفوفة، كل سؤال له نص وخيارات ورقم الإجابة الصحيحة (يبدأ العد من 0) و شرح =====
$questions = [
    [
        'q'       => 'ماذا يحدث لأوزان النموذج أثناء Inference؟',
        'options' => ['تتغير مع كل طلب', 'تُحذف بعد كل استعمال', 'تبقى ثابتة', 'تتضاعف تدريجياً'],
        'answer'  => 2,
        'explain' => 'الاستدلال يستعمل الأوزان كما هي، أما تعديلها فمن عمل مرحلة التدريب.',
    ],
    [
        'q'       => 'أي مما يلي مثال على Inference؟',
        'options' => ['ضبط أوزان شبكة على مليون صورة', 'جمع بيانات التدريب', 'إرسال صورة إلى نموذج مدرَّب ليصنّفها', 'تقسيم البيانات إلى تدريب واختبار'],
        'answer'  => 2,
        'explain' => 'استعمال نموذج مدرَّب على مدخل جديد للحصول على نتيجة هو الاستدلال.',
    ],
    [
        'q'       => 'ماذا تعني كلمة Latency؟',
        'options' => ['زمن الاستجابة لطلب واحد', 'عدد الطلبات في الثانية', 'حجم النموذج', 'دقة الجواب'],
        'answer'  => 0,
        'explain' => 'Latency هي الوقت بين إرسال الطلب ووصول الجواب. أما عدد الطلبات في الثانية فهو Throughput.',
    ],
    [
        'q'       => 'ما وظيفة دالة Softmax في مثال تصنيف الصور؟',
        'options' => ['تضغط الصورة', 'تدرّب النموذج', 'تحذف الأوزان الضعيفة', 'تحوّل الدرجات الخام إلى احتمالات مجموعها 100%'],
        'answer'  => 3,
        'explain' => 'Softmax تحوّل الدرجات إلى احتمالات، فنختار الصنف الأعلى احتمالاً.',
    ],
    [
        'q'       => 'ما هو الـ Token في النماذج اللغوية؟',
        'options' => ['وحدة نصية: كلمة أو جزء من كلمة', 'رمز دخول المستخدم', 'صورة صغيرة', 'ملف الأوزان'],
        'answer'  => 0,
        'explain' => 'النموذج اللغوي يقرأ ويولّد النص على شكل Tokens.',
    ],
    [
        'q'       => 'ما الغرض من التكميم (Quantization)؟',
        'options' => ['زيادة بيانات التدريب', 'نقل النموذج إلى السحابة', 'تمثيل الأوزان بدقة أقل لتصغير النموذج وتسريعه', 'حذف المستخدمين الخاملين'],
        'answer'  => 2,
        'explain' => 'مثلاً من 32 بت إلى 8 بت: حجم أصغر وسرعة أكبر، مع فقد بسيط في الدقة أحياناً.',
    ],
    [
        'q'       => 'ما ميزة تشغيل النموذج على الجهاز نفسه (Edge)؟',
        'options' => ['يحتاج دائماً إلى اتصال بالإنترنت', 'يعمل دون إرسال البيانات إلى خادم بعيد', 'يناسب أكبر النماذج دائماً', 'لا يحتاج إلى نموذج'],
        'answer'  => 1,
        'explain' => 'الخصوصية والعمل دون إنترنت، لكن النموذج يجب أن يكون صغيراً بما يناسب الجهاز.',
    ],
    [
        'q'       => 'أي المرحلتين تتكرر مع كل طلب من كل مستخدم؟',
        'options' => ['التدريب', 'جمع البيانات', 'تصميم قاعدة البيانات', 'الاستدلال Inference'],
        'answer'  => 3,
        'explain' => 'التدريب يحدث مرة أو على فترات، أما الاستدلال فيتكرر مع كل طلب، ولذلك تهمنا سرعته وتكلفته.',
    ],
    [
        'q'       => 'ما وظيفة ذاكرة KV Cache في النماذج اللغوية؟',
        'options' => ['حفظ حسابات الرموز السابقة لتجنب إعادتها', 'حفظ كلمات مرور المستخدمين', 'تدريب النموذج من جديد', 'حذف الرموز المكررة'],
        'answer'  => 0,
        'explain' => 'تخزين النتائج السابقة يوفر وقتاً عند توليد كل رمز جديد.',
    ],
    [
        'q'       => 'ماذا تعني Inference في علم الإحصاء؟',
        'options' => ['حذف القيم الشاذة', 'رسم الجداول', 'استنتاج خصائص مجتمع كامل من عينة منه', 'تدريب شبكة عصبية'],
        'answer'  => 2,
        'explain' => 'للمصطلح معنى مختلف في الإحصاء، فانتبه للسياق.',
    ],
];

$total  = count($questions);
$error  = '';
$result = false;   // تصبح true بعد تصحيح الاختبار
$chosen = [];      // اختيارات المستخدم: رقم السؤال => رقم الخيار (أو null)
$score  = 0;

// هل أرسل المستخدم الإجابات؟
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_check()) { // حماية CSRF كأي نموذج POST
        $error = 'انتهت صلاحية الصفحة، أعد المحاولة.';
    } else {
        $unanswered = 0;

        foreach ($questions as $i => $question) {
            // نقبل فقط رقماً صحيحاً بين 0 وعدد الخيارات - 1، وأي قيمة غير ذلك تُعدّ «بلا إجابة»
            $value = filter_var(
                post_text('q' . $i),
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 0, 'max_range' => count($question['options']) - 1]]
            );

            if ($value === false) { // false = مفقود أو غير صالح (انتبه: القيمة 0 صالحة)
                $chosen[$i] = null;
                $unanswered++;
            } else {
                $chosen[$i] = $value;
            }
        }

        if ($unanswered > 0) {
            $error = 'الرجاء الإجابة عن كل الأسئلة (بقي ' . $unanswered . ').';
        } else {
            foreach ($questions as $i => $question) {
                if ($chosen[$i] === $question['answer']) {
                    $score++; // إجابة صحيحة
                }
            }
            $result = true;
        }
    }
}

$pageTitle = 'اختبر نفسك';
require __DIR__ . '/includes/header.php';
?>

<h1>اختبر نفسك</h1>

<?php if ($result): // ===== عرض النتيجة ===== ?>

    <div class="card">
        <h2>نتيجتك</h2>
        <!-- dir="ltr" حتى لا ينقلب ترتيب الرقمين داخل الصفحة العربية فيظهر 10 / 3 بدل 3 / 10 -->
        <p class="stat" dir="ltr"><?= $score ?> / <?= $total ?></p>
        <p>
            <?php if ($score === $total): ?>
                ممتاز! أتقنت المصطلح.
            <?php elseif ($score >= $total * 0.6): ?>
                جيد، راجع الأسئلة الخاطئة أدناه.
            <?php else: ?>
                راجع صفحات الموقع ثم أعد المحاولة.
            <?php endif; ?>
        </p>
        <a class="button" href="quiz.php">أعد الاختبار</a>
    </div>

    <?php foreach ($questions as $i => $question): // مراجعة كل سؤال ?>
        <div class="card">
            <h2>السؤال <?= $i + 1 ?></h2>
            <p><?= e($question['q']) ?></p>
            <?php foreach ($question['options'] as $j => $option):
                // الصنف correct للإجابة الصحيحة، و wrong لاختيار المستخدم إن كان خاطئاً
                $class = '';
                if ($j === $question['answer']) { $class = 'correct'; }
                elseif ($j === $chosen[$i])     { $class = 'wrong'; }
            ?>
                <div class="option <?= $class ?>">
                    <?= e($option) ?>
                    <?php if ($j === $question['answer']): ?> ✔<?php endif; ?>
                    <?php if ($j === $chosen[$i] && $j !== $question['answer']): ?> ✘ (إجابتك)<?php endif; ?>
                </div>
            <?php endforeach; ?>
            <p><small><?= e($question['explain']) ?></small></p>
        </div>
    <?php endforeach; ?>

<?php else: // ===== عرض نموذج الأسئلة ===== ?>

    <p>عشرة أسئلة من اختيار واحد، وتظهر النتيجة والشرح بعد الإرسال.</p>

    <?php if ($error !== ''): ?>
        <p class="error"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="post" action="quiz.php">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

        <?php foreach ($questions as $i => $question): ?>
            <div class="card">
                <h2>السؤال <?= $i + 1 ?></h2>
                <p><?= e($question['q']) ?></p>
                <?php foreach ($question['options'] as $j => $option): ?>
                    <label class="option">
                        <!-- نفس الاسم q0 أو q1... لكل خيارات السؤال، فيُختار خيار واحد فقط -->
                        <input type="radio" name="q<?= $i ?>" value="<?= $j ?>"
                            <?= (isset($chosen[$i]) && $chosen[$i] === $j) ? 'checked' : '' ?>>
                        <?= e($option) ?>
                    </label>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <button type="submit" class="button">إرسال الإجابات</button>
    </form>

<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>

<?php // ملف: includes/footer.php — الجزء السفلي المشترك ?>
</main> <!-- نهاية محتوى الصفحة -->

<footer>
    <p>Inference – Educational Website &copy; <?= date('Y') // السنة الحالية ?></p>
    <?php // رابط تسجيل دخول المدير ($base لأن الصفحة قد تكون داخل admin/) ?>
    <p><a href="<?= $base ?? '' ?>admin/login.php">دخول المدير</a></p>
</footer>

<script src="<?= $base ?? '' ?>assets/js/script.js"></script> <!-- في آخر الصفحة حتى تكون العناصر قد حُمّلت -->
</body>
</html>

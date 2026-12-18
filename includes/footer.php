<?php // ملف: includes/footer.php — الجزء السفلي المشترك ?>
</main> <!-- نهاية محتوى الصفحة -->

<footer>
    <p>Inference – Educational Website &copy; <?= date('Y') // السنة الحالية ?></p>
</footer>

<script src="<?= $base ?? '' ?>script.js"></script> <!-- في آخر الصفحة حتى تكون العناصر قد حُمّلت -->
</body>
</html>

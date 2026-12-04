            </div>
        </main>
    </div>

    <div class="toast" id="toast" role="status" aria-live="polite"></div>

    <?php if (!empty($pageScripts) && is_array($pageScripts)): ?>
        <?php foreach ($pageScripts as $scriptSrc): ?>
            <script src="<?= clean($scriptSrc) ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
<?php
$adminJsFile = dirname(__DIR__, 3) . '/Public/js/admin.js';
$adminJsVer  = is_file($adminJsFile) ? (string)filemtime($adminJsFile) : '1';
?>
    <script src="<?= clean(baseUrl('Public/js/admin.js') . '?v=' . $adminJsVer) ?>"></script>
</body>
</html>

            </div>
        </main>
    </div>

    <div class="toast" id="toast" role="status" aria-live="polite"></div>

    <?php if (!empty($pageScripts) && is_array($pageScripts)): ?>
        <?php foreach ($pageScripts as $scriptSrc): ?>
            <script src="<?= clean($scriptSrc) ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
    <script src="<?= clean(baseUrl('Public/js/admin.js')) ?>"></script>
</body>
</html>

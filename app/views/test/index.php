<section>
    <div>
        Test to see if I can get this working
    </div>
    <div>
        <?php
            foreach ($tests as $test): ?>
                <p> <?php echo htmlspecialchars($test['name']); ?></p> <br />

        <?php endforeach; ?>
    </div>
</section>

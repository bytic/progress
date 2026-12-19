<?php

?>
<div class="container">
    <div class="section-heading">
        <h2>Circle spinners</h2>
        <span class="text-secondary small">4 variants</span>
    </div>

    <pre><code>
echo \ByTIC\Progress\Spinners\SpinnerCircles::circle01();
    </code></pre>

    <div class="row">
        <?php $circles = ['circle01','circle02','circle03','circle04']; ?>
        <?php foreach ($circles as $circle) { ?>
            <div class="col-6 col-lg-3 mb-3">
                <div class="demo-card">
                    <div class="demo-card-header"><strong class="small"><?php echo $circle ?></strong></div>
                    <div class="demo-card-body">
                        <?php echo \ByTIC\Progress\Spinners\SpinnerCircles::$circle(); ?>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>
<?php

?>
<div class="container">
    <div class="section-heading">
        <h2>Pulsing indicators</h2>
        <span class="text-secondary small">2 variants</span>
    </div>

    <pre><code>
echo \ByTIC\Progress\Spinners\SpinnerPulsing::pulsing01();
    </code></pre>

    <div class="row">
        <?php $circles = ['pulsing01','pulsing02']; ?>
        <?php foreach ($circles as $circle) { ?>
            <div class="col-6 col-lg-3 mb-3">
                <div class="demo-card">
                    <div class="demo-card-header"><strong class="small"><?php echo $circle ?></strong></div>
                    <div class="demo-card-body">
                        <?php echo \ByTIC\Progress\Spinners\SpinnerPulsing::$circle(); ?>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>
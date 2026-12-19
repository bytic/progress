<?php

?>
<div class="container mb-5">
    <div class="section-heading">
        <h2>Text loaders</h2>
        <span class="text-secondary small">Sequential status</span>
    </div>

    <pre><code>
echo \ByTIC\Progress\Loaders\TextSwitching::animateDown(
    ['Loading robots', 'Powering up', 'Doing the work', 'All done']
);
    </code></pre>

    <div class="row">
        <div class="col-6 col-lg-3 mb-3">
            <div class="demo-card">
                <div class="demo-card-header"><strong class="small">1 step</strong></div>
                <div class="demo-card-body">
                    <?php echo \ByTIC\Progress\Loaders\TextSwitching::animateDown(
                        ['All done']
                    ); ?>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 mb-3">
            <div class="demo-card">
                <div class="demo-card-header"><strong class="small">2 steps</strong></div>
                <div class="demo-card-body">
                    <?php echo \ByTIC\Progress\Loaders\TextSwitching::animateDown(
                        ['Doing the work', 'All done']
                    ); ?>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 mb-3">
            <div class="demo-card">
                <div class="demo-card-header"><strong class="small">3 steps</strong></div>
                <div class="demo-card-body">
                    <?php echo \ByTIC\Progress\Loaders\TextSwitching::animateDown(
                        ['Powering up', 'Doing the work', 'All done']
                    ); ?>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3 mb-3">
            <div class="demo-card">
                <div class="demo-card-header"><strong class="small">4 steps</strong></div>
                <div class="demo-card-body">
                    <?php echo \ByTIC\Progress\Loaders\TextSwitching::animateDown(
                        ['Loading robots', 'Powering up', 'Doing the work', 'All done']
                    ); ?>
                </div>
            </div>
        </div>
    </div>
</div>
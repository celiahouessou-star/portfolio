<?php /* 04 — PROCESSUS CRÉATIF (étapes cliquables : preuves concrètes tirées des projets) */ ?>
<section class="process section" id="processus">
    <div class="container">
        <div class="section-head section-head--center">
            <?= eyebrow(4) ?>
            <h2 class="title-lg reveal">Processus créatif</h2>
            <p class="script script--sm reveal"><?= e($c['process_intro']) ?></p>
            <?php if (!empty($c['process_hint'])): ?><p class="process__hint reveal"><?= e($c['process_hint']) ?></p><?php endif; ?>
        </div>

        <ol class="timeline">
            <span class="timeline__line"><span class="timeline__progress"></span></span>
            <?php foreach ($c['process'] as $k => $step): $has = !empty($step['proof']); ?>
                <li class="timeline__step reveal<?= $has ? ' has-proof' : '' ?>" style="--d: <?= $k * 0.1 ?>s">
                    <span class="timeline__dot"><?= num($k + 1) ?></span>
                    <h3><?= e($step['title']) ?></h3>
                    <p><?= e($step['text']) ?></p>
                    <?php if ($has): ?>
                        <!-- Le bouton couvre toute l'étape (voir .timeline__btn::after) -->
                        <button class="timeline__btn" type="button" aria-expanded="false" aria-controls="proof-<?= $k ?>">
                            Preuve · <?= e($step['proof']['project']) ?>
                        </button>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>

        <?php foreach ($c['process'] as $k => $step): if (empty($step['proof'])) continue; $pf = $step['proof']; ?>
            <div class="proof" id="proof-<?= $k ?>" hidden>
                <div class="proof__text">
                    <p class="proof__eyebrow"><?= num($k + 1) ?> · <?= e($step['title']) ?></p>
                    <h3 class="proof__project"><?= e($pf['project']) ?><?php if (!empty($pf['year'])): ?> <span><?= e($pf['year']) ?></span><?php endif; ?></h3>
                    <p><?= e($pf['text']) ?></p>
                    <ul class="links">
                        <?php if (!empty($pf['anchor'])): ?>
                            <li><a class="link-btn" href="#<?= e($pf['anchor']) ?>"><?= icon('arrow') ?><span>Voir le projet</span></a></li>
                        <?php endif; ?>
                        <?php foreach (array_filter($pf['links'] ?? [], fn($l) => !empty($l['url'])) as $l): ?>
                            <li><a class="link-btn" href="<?= e($l['url']) ?>" target="_blank" rel="noopener"><?= icon($l['icon'] ?? 'external') ?><span><?= e($l['label']) ?></span></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="proof__media proof__media--<?= count($pf['images']) ?>">
                    <?php foreach ($pf['images'] as $img): ?>
                        <figure class="zoomable" data-group="proof-<?= $k ?>" data-title="<?= e($step['title'] . ' — ' . $pf['project']) ?>">
                            <img src="<?= img($img) ?>"<?= dims($img) ?> alt="<?= e($step['title'] . ' — ' . $pf['project']) ?>" loading="lazy">
                        </figure>
                    <?php endforeach; ?>
                </div>
                <button class="proof__close" type="button" aria-label="Fermer la preuve">×</button>
            </div>
        <?php endforeach; ?>
    </div>
</section>

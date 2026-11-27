<?php
/** @var int $idExpe */
/** @var array|null $expe */
/** @var array $membres */

if (!isset($membres))
    $membres = [];

$currentPage = basename($_SERVER['PHP_SELF']);
$isParticipant = in_array('Participant', $_SESSION['roles'] ?? [], true);
?>

<div class="expe-page">
    <main id="main-content" class="home-main">
        <?php if ($expe): ?>
            <section class="section-experimentations"> 
                <h1><?= htmlspecialchars($expe['nomExpe']) ?></h1>
            </section>
            <nav class="vueExpe-tabs" aria-label="Navigation expérimentation">
                <form action="/vueExpeParticipant.php" method="post" class="inline-form">
                    <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">
                    <button type="submit" class="<?= $currentPage === 'vueExpeParticipant.php' ? 'active' : '' ?>">
                        Vue globale
                    </button>
                </form>

                <form action="/vueStatsParticipant.php" method="post" class="inline-form">
                    <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">
                    <button type="submit" class="<?= $currentPage === 'vueStatsParticipant.php' ? 'active' : '' ?>">
                        Vue Statistique
                    </button>
                </form>

                <?php if (!$isParticipant): ?>
                    <form action="/gestionExpe.php" method="post" class="inline-form">
                        <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">
                        <button type="submit" class="<?= $currentPage === 'gestionExpe.php' ? 'active' : '' ?>">
                            Gestion de l'expérimentation
                        </button>
                    </form>

                    <form action="/participantsExpe.php" method="post" class="inline-form">
                        <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">
                        <button type="submit" class="<?= $currentPage === 'participantsExpe.php' ? 'active' : '' ?>">
                            Participants
                        </button>
                    </form>
                <?php endif; ?>

                <form action="/documents.php" method="get" class="inline-form">
                    <input type="hidden" name="idExpe" value="<?= (int) $idExpe ?>">
                    <button type="submit" class="<?= $currentPage === 'documents.php' ? 'active' : '' ?>">
                        Documents
                    </button>
                </form>
            </nav>
            <section class="vueExpe-description">
                <h2>Description :</h2>
                <p><?= htmlspecialchars($expe['descExpe']) ?></p>
                <h3>Membres de l'expérimentation</h3>
                <?php if ($membres): ?>
                    <ul class="vueExpe-members">
                        <?php foreach ($membres as $m): ?>
                            <li class="vueExpe-member">
                                <span>
                                    <?= htmlspecialchars($m['prenomUtilisateur'] . ' ' . $m['nomUtilisateur']) ?>
                                    <?php if (isset($_SESSION['idUtilisateur']) && (int) $m['idUtilisateur'] === (int) $_SESSION['idUtilisateur']): ?>
                                        <a class="vueExpe-member-remove" href="#" aria-label="Me retirer">✕</a>
                                    <?php endif; ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="vueExpe-empty">Aucun membre pour le moment.</p>
                <?php endif; ?>
            </section>
        <?php else: ?>
            <section class="section-experimentations">
                <h1>Expérimentation n°<?= $idExpe ?></h1>
            </section>
            <nav class="vueExpe-tabs" aria-label="Navigation expérimentation">
                <a href="vueExpeParticipant.php?idExpe=<?= (int) $idExpe ?>"
                class="<?= $currentPage === 'vueExpeParticipant.php' ? 'active' : '' ?>">
                    Vue globale
                </a>
                <a href="vueStatsParticipant.php?idExpe=<?= (int) $idExpe ?>"
                class="<?= $currentPage === 'vueStatsParticipant.php' ? 'active' : '' ?>">
                    Vue Statistique
                </a>
            </nav>
            <section class="vueExpe-description">
                <h2>Description :</h2>
                <p>Scratch at fleas, meow until belly rubs, hide behind curtain when vacuum cleaner is on scratch strangers and poo on owners food. My cat stared at me he was sipping his tea, too tickle
                    my belly at your own peril i will pester for food when you're in the kitchen even if it's salad   toy mouse squeak roll over  soft kitty warm kitty little ball of furr  my slave human didn't give
                    me any food so i pooped on the floor. Steal the warm chair right after you get up kitten is playing with dead mouse  the dog smells bad. Kitty kitty mewl for food at 4am. Friends are not
                    food where is it? i saw that bird i need to bring it home to mommy squirrel! . Lie on your belly and purr when you are asleep mew but attack dog, run away and pretend to be victim but
                    steal mom's crouton while she is in the bathroom and lick face hiss at owner, pee a lot, and meow repeatedly scratch at fence purrrrrr eat muffins and poutine until owner comes back
                    catch eat throw up catch eat throw up bad birds. Cough furball into food bowl then scratch owner for a new one white cat sleeps on a black shirt  make it to the carpet before i vomit
                    mmmmmm, but so you're just gonna scroll by without saying meowdy? yet present belly, scratch hand when stroked for poop on couch for cat jumps and falls onto the couch purrs and
                    wakes up in a new dimension filled with kitty litter meow meow yummy there is a bunch of cats hanging around eating catnip . Eat plants, meow, and throw up because i ate plants stare
                    out cat door then go back inside and cat is love, cat is life so sleep on my human's head but run at 3am. Jump on human and sleep on her all night long be long in the bed, purr in the
                    morning and then give a bite to every human around for not waking up request food, purr loud scratch the walls, the floor, the windows, the humans.</p>
                <h3>Membres de l'expérimentation</h3>
                <?php if ($membres): ?>
                    <ul class="vueExpe-members">
                        <?php foreach ($membres as $m): ?>
                            <li class="vueExpe-member">
                                <span>
                                    <?= htmlspecialchars($m['prenomUtilisateur'] . ' ' . $m['nomUtilisateur']) ?>
                                    <?php if (isset($_SESSION['idUtilisateur']) && (int) $m['idUtilisateur'] === (int) $_SESSION['idUtilisateur']): ?>
                                        <a class="vueExpe-member-remove" href="#" aria-label="Me retirer">✕</a>
                                    <?php endif; ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="vueExpe-empty">Aucun membre pour le moment.</p>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </main>
</div>
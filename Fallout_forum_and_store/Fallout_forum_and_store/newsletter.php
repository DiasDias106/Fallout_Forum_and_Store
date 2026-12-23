<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['enviar_newsletter'])) {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mail = new PHPMailer(true);

        try {

            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = //enter your email here
            $mail->Password = //enter your app password here
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';

            $mail->setFrom('youremail@example.com', 'Wasteland News');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = '🎮 Wasteland News: The Latest Edition - Fallout Universe';
            $mail->Body = nl2br('
<h2>Date: March 2025</h2>
<p>Hello, Wastelanders! 👋</p>

<p>Welcome to the latest edition of <b>Wasteland News</b>, the newsletter that brings you everything about the iconic Fallout universe! Let&#39;s take a look at the latest releases, tips and much more about this post-apocalyptic universe that has won hearts around the world.</p>

<h3>💥 News: Fallout 5?</h3>
<p>What&#39;s new on the horizon? Is <b>Fallout 5</b> in development? The answer is still a little unclear, but Bethesda sources have confirmed the studio is very busy with new projects, including <i>The Elder Scrolls VI</i>. Meanwhile, the Fallout universe keeps growing with updates and content for <b>Fallout 76</b>.</p>

<h3>🛠️ Fallout 76 - A New Era!</h3>
<p>For fans of <b>Fallout 76</b>, the game keeps getting big updates. The latest <b>Season Pass</b> brought new quests, gear and more events. Now is the perfect time to team up with your friends and explore Appalachia.</p>

<h3>🎮 Fallout 4 - A Survival Odyssey</h3>
<p>The <b>Game of the Year (GOTY)</b> <b>Fallout 4</b> edition includes all the expansions, such as <i>Far Harbor</i> and <i>Nuka-World</i>, for a complete experience. Tip: visit the <i>Memory Den</i> in Diamond City for exciting quests linked to the protagonist&#39;s past.</p>

<h3>🔧 Fallout New Vegas - The Classic That Never Gets Old</h3>
<p>Released in 2010, <b>Fallout New Vegas</b> is still one of the most iconic RPGs. Thanks to the modding community, you can try graphical improvements and new content.</p>

<h3>📰 Fallout History and Culture</h3>
<p>The Fallout universe deals with themes such as corporate power and the impact of nuclear weapons. If you love the lore, check out the series&#39; books and comics!</p>

<h3>🌍 Fallout in the Real World</h3>
<p>The Fallout franchise goes beyond the games! From conventions to official collectibles such as T-shirts and action figures, there is always something new for fans.</p>

<h3>🎁 Exclusive Deals</h3>
<p><b>Wasteland News</b> has prepared exclusive deals for our readers! Keep an eye on the site and grab special discounts on Fallout items.</p>

<h3>🔮 The Future of Fallout</h3>
<p>Although <b>Fallout 5</b> has not been announced yet, the franchise keeps growing. New products and updates are on the way!</p>

<h3>💬 Get in Touch!</h3>
<p>Did you enjoy today&#39;s edition? Have suggestions or want to share your Wasteland adventures? Reply to this newsletter or find us on social media!</p>

<h4><b>Follow us on social media:</b></h4>
<ul>
<li><b>Facebook:</b> @FalloutFans</li>
<li><b>Twitter:</b> @WastelandNews</li>
<li><b>Instagram:</b> @FalloutUnite</li>
<li><b>YouTube:</b> Wasteland Broadcasting</li>
</ul>

<p><b>Thanks for being a Wastelander!</b><br>
Stay safe, stay informed and keep exploring the nuclear wasteland bravely.</p>

<p><b>See you in the next edition!<br>
Equipe Wasteland News</b></p>
');


            $mail->AltBody = nl2br('
<h2>Date: March 2025</h2>
<p>Hello, Wastelanders! 👋</p>

<p>Welcome to the latest edition of <b>Wasteland News</b>, the newsletter that brings you everything about the iconic Fallout universe! Let&#39;s take a look at the latest releases, tips and much more about this post-apocalyptic universe that has won hearts around the world.</p>

<h3>💥 News: Fallout 5?</h3>
<p>What&#39;s new on the horizon? Is <b>Fallout 5</b> in development? The answer is still a little unclear, but Bethesda sources have confirmed the studio is very busy with new projects, including <i>The Elder Scrolls VI</i>. Meanwhile, the Fallout universe keeps growing with updates and content for <b>Fallout 76</b>.</p>

<h3>🛠️ Fallout 76 - A New Era!</h3>
<p>For fans of <b>Fallout 76</b>, the game keeps getting big updates. The latest <b>Season Pass</b> brought new quests, gear and more events. Now is the perfect time to team up with your friends and explore Appalachia.</p>

<h3>🎮 Fallout 4 - A Survival Odyssey</h3>
<p>The <b>Game of the Year (GOTY)</b> <b>Fallout 4</b> edition includes all the expansions, such as <i>Far Harbor</i> and <i>Nuka-World</i>, for a complete experience. Tip: visit the <i>Memory Den</i> in Diamond City for exciting quests linked to the protagonist&#39;s past.</p>

<h3>🔧 Fallout New Vegas - The Classic That Never Gets Old</h3>
<p>Released in 2010, <b>Fallout New Vegas</b> is still one of the most iconic RPGs. Thanks to the modding community, you can try graphical improvements and new content.</p>

<h3>📰 Fallout History and Culture</h3>
<p>The Fallout universe deals with themes such as corporate power and the impact of nuclear weapons. If you love the lore, check out the series&#39; books and comics!</p>

<h3>🌍 Fallout in the Real World</h3>
<p>The Fallout franchise goes beyond the games! From conventions to official collectibles such as T-shirts and action figures, there is always something new for fans.</p>

<h3>🎁 Exclusive Deals</h3>
<p><b>Wasteland News</b> has prepared exclusive deals for our readers! Keep an eye on the site and grab special discounts on Fallout items.</p>

<h3>🔮 The Future of Fallout</h3>
<p>Although <b>Fallout 5</b> has not been announced yet, the franchise keeps growing. New products and updates are on the way!</p>

<h3>💬 Get in Touch!</h3>
<p>Did you enjoy today&#39;s edition? Have suggestions or want to share your Wasteland adventures? Reply to this newsletter or find us on social media!</p>

<h4><b>Follow us on social media:</b></h4>
<ul>
<li><b>Facebook:</b> @FalloutFans</li>
<li><b>Twitter:</b> @WastelandNews</li>
<li><b>Instagram:</b> @FalloutUnite</li>
<li><b>YouTube:</b> Wasteland Broadcasting</li>
</ul>

<p><b>Thanks for being a Wastelander!</b><br>
Stay safe, stay informed and keep exploring the nuclear wasteland bravely.</p>

<p><b>See you in the next edition!<br>
Equipe Wasteland News</b></p>
');

            if ($mail->send()) {
                echo 'Newsletter sent successfully to ' . $email . '!';
                header('Location: sucesso.php?email=' . urlencode($email));
            } else {
                echo 'Error sending the newsletter. Please try again.';
                header('Location: erro.php');
            }
        } catch (Exception $e) {
            echo "Error sending the email. Error: {$mail->ErrorInfo}";
            header('Location: erro.php');
        }
    } else {
        echo "Please enter a valid email.";
        header('Location: erro.php');
    }
}
?>

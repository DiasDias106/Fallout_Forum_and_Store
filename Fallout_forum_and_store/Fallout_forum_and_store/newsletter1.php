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
            $mail->Password = // enter your app password here
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';


            $mail->setFrom('youremail@example.com', 'Wasteland News');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = '🌟 Atomic Shop News - March 2025 Edition';
            $mail->Body = nl2br('
Date: March 2025

Hello, Wasteland Survivors! 👋

Welcome to Atomic Shop News, where we bring you all the news and deals from our store dedicated to Games, Figures and Collectibles inspired by the Fallout universe. Get ready to find the perfect pieces to grow your collection and enrich your experience of the nuclear apocalypse.

🔥 <b>March Deals You Can&#39;t Miss</b><br>
This month our store has amazing discounts on your favourite Fallout items. Whether you love collectibles or are looking for new games, we have deals for everyone!<br><br>

<b>30% off all Fallout Games!</b><br>
Don&#39;t miss the chance to get your favourite Fallout game at great prices. Fallout 4 and Fallout 76 at special prices!<br><br>

<b>Exclusive Collectibles - 25% Off!</b><br>
Grow your collection with amazing Fallout 76 and Vault Boy figures and much more, with 25% off in this limited edition.<br><br>

<b>Fallout Figure Bundle - Buy 2, Get 1 Free!</b><br>
Get exclusive figures of your favourite Fallout characters and receive a free surprise!<br><br>

🛍️ <b>New Products at the Atomic Shop</b><br>
This month our store received new collectibles and special game editions to make your collection even more complete. Check out some of the must-have releases!<br><br>

- <b>Fallout 4 Figure - Power Armor</b><br>
- <b>Vault Boy Figure - Limited Edition</b><br>
- <b>Fallout Games - GOTY (Game of the Year) Edition</b><br><br>

🌍 <b>Exclusive Collectibles</b><br>
The Atomic Shop is proud to bring rare, exclusive items to true Fallout fans. Be sure to check out the most sought-after pieces in our store:<br><br>

- <b>Vault-Tec - Collector&#39;s Backpack</b><br>
- <b>Fallout 76 Miniatures - Complete Collection</b><br>
- <b>Fallout Posters and Art - Limited Edition</b><br><br>

💥 <b>Watch Out for Flash Sales!</b><br>
Keep an eye out for the regular flash sales at the Atomic Shop. Limited items and exclusive discounts, for a limited time only. Don&#39;t miss the chance to get a rare item at a reduced price!<br><br>

⚡ <b>Join the Community and Win Prizes!</b><br>
Join our community and win exclusive Atomic Shop prizes! Share photos of your collection, games or figures and use the hashtag <b>#AtomicShopFallout</b> on social media for a chance to win giveaways!<br><br>

🔮 <b>Don&#39;t Miss Our Deals!</b><br>
Visit our online store and enjoy the Atomic Shop&#39;s special prices! Don&#39;t forget to subscribe to our newsletter to get all the news straight to your inbox and never miss a deal.<br><br>

<b>Subscribe now and get 10% off your first order!</b><br><br>

💬 <b>Connect with the Atomic Shop:</b><br>
We are proud to be part of your journey through the Fallout universe! Follow us on social media and stay up to date with all the news:<br><br>

- <b>Facebook:</b> @AtomicShopOfficial<br>
- <b>Instagram:</b> @AtomicShopFallout<br>
- <b>Twitter:</b> @AtomicShopVault<br><br>

Equipe Atomic Shop<br>
<b>Your official store for Fallout Games, Figures and Collectibles!</b><br><br>

💥 <b>Connect with the Community:</b><br>
Share your purchases and builds with the hashtag <b>#AtomicShopAdventures</b> and show the world how you are enjoying your exclusive Atomic Shop items!<br><br>

<b>Equipe Atomic Shop</b><br>
<b>The Future of the Wasteland Is in Your Hands! 🛒</b><br>
');
            $mail->AltBody = nl2br('
Date: March 2025

Hello, Wasteland Survivors! 👋

Welcome to Atomic Shop News, where we bring you all the news and deals from our store dedicated to Games, Figures and Collectibles inspired by the Fallout universe. Get ready to find the perfect pieces to grow your collection and enrich your experience of the nuclear apocalypse.

🔥 <b>March Deals You Can&#39;t Miss</b><br>
This month our store has amazing discounts on your favourite Fallout items. Whether you love collectibles or are looking for new games, we have deals for everyone!<br><br>

<b>30% off all Fallout Games!</b><br>
Don&#39;t miss the chance to get your favourite Fallout game at great prices. Fallout 4 and Fallout 76 at special prices!<br><br>

<b>Exclusive Collectibles - 25% Off!</b><br>
Grow your collection with amazing Fallout 76 and Vault Boy figures and much more, with 25% off in this limited edition.<br><br>

<b>Fallout Figure Bundle - Buy 2, Get 1 Free!</b><br>
Get exclusive figures of your favourite Fallout characters and receive a free surprise!<br><br>

🛍️ <b>New Products at the Atomic Shop</b><br>
This month our store received new collectibles and special game editions to make your collection even more complete. Check out some of the must-have releases!<br><br>

- <b>Fallout 4 Figure - Power Armor</b><br>
- <b>Vault Boy Figure - Limited Edition</b><br>
- <b>Fallout Games - GOTY (Game of the Year) Edition</b><br><br>

🌍 <b>Exclusive Collectibles</b><br>
The Atomic Shop is proud to bring rare, exclusive items to true Fallout fans. Be sure to check out the most sought-after pieces in our store:<br><br>

- <b>Vault-Tec - Collector&#39;s Backpack</b><br>
- <b>Fallout 76 Miniatures - Complete Collection</b><br>
- <b>Fallout Posters and Art - Limited Edition</b><br><br>

💥 <b>Watch Out for Flash Sales!</b><br>
Keep an eye out for the regular flash sales at the Atomic Shop. Limited items and exclusive discounts, for a limited time only. Don&#39;t miss the chance to get a rare item at a reduced price!<br><br>

⚡ <b>Join the Community and Win Prizes!</b><br>
Join our community and win exclusive Atomic Shop prizes! Share photos of your collection, games or figures and use the hashtag <b>#AtomicShopFallout</b> on social media for a chance to win giveaways!<br><br>

🔮 <b>Don&#39;t Miss Our Deals!</b><br>
Visit our online store and enjoy the Atomic Shop&#39;s special prices! Don&#39;t forget to subscribe to our newsletter to get all the news straight to your inbox and never miss a deal.<br><br>

<b>Subscribe now and get 10% off your first order!</b><br><br>

💬 <b>Connect with the Atomic Shop:</b><br>
We are proud to be part of your journey through the Fallout universe! Follow us on social media and stay up to date with all the news:<br><br>

- <b>Facebook:</b> @AtomicShopOfficial<br>
- <b>Instagram:</b> @AtomicShopFallout<br>
- <b>Twitter:</b> @AtomicShopVault<br><br>

Equipe Atomic Shop<br>
<b>Your official store for Fallout Games, Figures and Collectibles!</b><br><br>

💥 <b>Connect with the Community:</b><br>
Share your purchases and builds with the hashtag <b>#AtomicShopAdventures</b> and show the world how you are enjoying your exclusive Atomic Shop items!<br><br>

<b>Equipe Atomic Shop</b><br>
<b>The Future of the Wasteland Is in Your Hands! 🛒</b><br>
');

            if ($mail->send()) {
                echo 'Newsletter sent successfully to ' . $email . '!';
                header('Location: sucesso3.php?email=' . urlencode($email));
            } else {
                echo 'Error sending the newsletter. Please try again.';
                header('Location: erro3.php');
            }
        } catch (Exception $e) {
            echo "Error sending the email. Error: {$mail->ErrorInfo}";
            header('Location: erro3.php');
        }
    } else {
        echo "Please enter a valid email.";
        header('Location: erro3.php');
    }
}
?>


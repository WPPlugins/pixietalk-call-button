=== PixieTalk Call Button ===
Contributors: pixietech
Tags: click to call, call button, live chat, voice call, contact
Requires at least: 5.5
Tested up to: 7.1
Requires PHP: 7.2
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A "Talk to us" button for your site: visitors call, video call or chat with your business from the browser, and you answer in the PixieTalk app.

== Description ==

Visitors tap the button, then call or chat with your business from their browser, with no app and no sign-up. You answer in the PixieTalk app. When nobody is free, they leave a voicemail.

Enter your Business ID and the button appears on every page. You can change its text, hide it on chosen pages, and hide it while you are logged in.

The plugin loads the same widget as PixieTalk's copy-and-paste website code.

**You need a PixieTalk business account.** The button connects visitors to your business through the PixieTalk service; without an account there is nobody for it to reach. [Get the PixieTalk app on Google Play](https://play.google.com/store/apps/details?id=com.pixietech.pixietalk) to set up your business and answer calls.

== External services ==

This plugin connects to PixieTalk, a service run by PixieTech LLC at talk.pixierobo.com, which carries the calls, video calls and chats between your visitors and your business. Nothing is loaded or sent until you enter your Business ID under Settings → PixieTalk and save.

Once you have, on every page where the button shows:

* The visitor's browser loads the button's script, pixietalk-widget.js, from talk.pixierobo.com (or the server address in the plugin's settings), and asks the service whether your website is allowed to show your business's button. These requests send your Business ID, your website's address, and what every web request carries: the visitor's IP address and browser details. No cookies are set.
* Only when a visitor taps the button does the call and chat panel open from the same service. What they then say, show, type or send (and the name, phone number or email they enter) goes to your business through PixieTalk, as described in the privacy policy.

PixieTalk terms of service: https://talk.pixierobo.com/terms
PixieTalk privacy policy: https://talk.pixierobo.com/privacy

== Installation ==

1. Install the PixieTalk app from [Google Play](https://play.google.com/store/apps/details?id=com.pixietech.pixietalk) and set up your business.
2. In your WordPress admin, go to Plugins → Add New, search for "PixieTalk Call Button", then Install Now and Activate.
3. Go to Settings → PixieTalk, enter your Business ID and save.
4. In the PixieTalk app, open Business → Websites and add your website's address, for example example.com.

== Frequently Asked Questions ==

= Where do I get the PixieTalk app? =

On [Google Play](https://play.google.com/store/apps/details?id=com.pixietech.pixietalk). You answer your website's calls and chats in it.

= Where do I find my Business ID? =

In the PixieTalk app, under Business.

= The button doesn't appear. =

Check that your Business ID is saved under Settings → PixieTalk, and that your website's address is in the PixieTalk app under Business → Websites (add both example.com and www.example.com if your site uses both). If "Hide the button while I am logged in" is ticked, log out or use a private window to see it.

= Can I keep the button off some pages? =

Yes. Under Settings → PixieTalk, list the page slugs or IDs to hide it on, separated by commas, for example: checkout, 42.

= Does it slow my site down? =

The button's script is small and loads without holding up your page. The call and chat panel loads only when a visitor taps the button.

= Do visitors need an app or an account? =

No. They call or chat from their browser.

== Changelog ==

= 1.0.0 =
* First release.

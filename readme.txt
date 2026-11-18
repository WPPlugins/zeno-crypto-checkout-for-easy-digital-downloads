=== Zeno Crypto Checkout for Easy Digital Downloads ===
Contributors: zenobank, kprajapati22
Tags: crypto, web3, bitcoin, ethereum
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.3
License: GPLv2
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Accept crypto on Easy Digital Downloads with 0.1% fee

== Description ==

Accept crypto on Easy Digital Downloads with 0.1% fee

Zeno Crypto Checkout for Easy Digital Downloads lets your store receive crypto and Binance Pay payments directly through **on-chain transactions**


See exactly what your customers will experience at checkout:  
[Try the checkout demo](https://pay.zenobank.io/demo)

Questions? Check the [FAQs](https://zenobank.io/#faqs)  
Or reach out through [Telegram](https://t.me/zenobank)


== External services ==

This plugin sends order data (amount, currency) to api.zenobank.io to process crypto payments.

[Terms of Service](https://zenobank.io/terms) | [Privacy Policy](https://zenobank.io/privacy)

== Installation ==

1. Install via the **WordPress Plugin Installer** or upload manually.  
2. Activate the plugin under **Plugins → Installed Plugins**.  
3. Go to [dashboard.zenobank.io](https://dashboard.zenobank.io/) and create your account.  
4. Add a wallet address (this is where you will receive funds).  
5. In your dashboard, go to **Integrations → Easy Digital Download**, and click **Connect**.  
6. Copy the generated **API key**.  
7. In your EDD store, open the **Downloads -> Settings -> Payments -> Zeno** settings and paste the API key.  
8. Save changes, enable the gateway, and start accepting crypto payments.


== Changelog ==

= 1.0.3 =

* Fixed payments not being confirmed on multisite subsites after network activation
* Tested up to WordPress 7.1
* The plugin now identifies itself with a standard User-Agent header

= 1.0.2 =

* Declared compatibility with WordPress 7.0

= 1.0.1 =

* Drop the Requires Plugins header so the gateway works with both the free Easy Digital Downloads and Easy Digital Downloads (Pro). A runtime check still ensures EDD is active.

= 1.0.0 =

* Release
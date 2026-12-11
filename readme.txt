=== Zeno Crypto Checkout for Easy Digital Downloads ===
Contributors: zenobank, hugopino, kprajapati22
Tags: crypto, cryptocurrency, usdt, binance pay, payment gateway
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.4
License: GPLv2
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Sell digital products for USDT, USDC, Bitcoin, Binance Pay and Bybit Pay. 0.1% fee on crypto, 0% on Binance Pay and Bybit Pay. No KYC.

== Description ==

Let your customers pay for ebooks, software, courses and any other download with crypto. When the payment arrives, Easy Digital Downloads completes the order and the customer gets their files right away.

Connect your store in a couple of minutes, with no KYC and no merchant account.

[Try the checkout](https://pay.zenobank.io/demo) | [Docs](https://docs.zenobank.io) | [Support](https://zenobank.io/support)

= What your customers see =

At checkout they pick Zeno Bank, choose how they want to pay and get a payment page with the exact amount, the address and a QR code. They can pay from a wallet app, a browser wallet such as MetaMask or Phantom, an exchange withdrawal, or straight from Binance Pay or Bybit Pay.

Your prices stay in your store currency. The amount is converted to crypto when the customer pays, from more than 150 fiat currencies.

= Ways to pay =

* USDT, USDC and PYUSD
* Bitcoin, Litecoin, Ethereum, BNB, Solana and Polygon
* Ethereum, BNB Chain, Tron, Solana, Arbitrum One, Base, Polygon, Bitcoin and Litecoin networks
* Binance Pay and Bybit Pay, with your personal account

You decide which of them show up at checkout. [Full list of supported tokens](https://docs.zenobank.io/supported-tokens).

= Where the money goes =

Binance Pay and Bybit Pay payments land in your own Binance or Bybit account. For on-chain payments you choose: send them to your own wallet, or let Zeno Bank hold them and withdraw whenever you like.

= Orders you can trust =

Before an order is completed, the plugin confirms the payment with Zeno Bank and checks that it covers the full order total. Orders that are already completed or refunded are never changed, and each paid order links to its payment in your Zeno Bank dashboard.

= Pricing =

* Crypto payments: 0.1% plus the network fee
* Binance Pay and Bybit Pay: free
* Withdrawals from a custodial balance: $1 plus the network fee

More on the [fees page](https://docs.zenobank.io/fees).

== External services ==

This plugin sends order data (amount, currency) to api.zenobank.io to process crypto payments.

[Terms of Service](https://zenobank.io/terms) | [Privacy Policy](https://zenobank.io/privacy)

== Installation ==

1. Install and activate the plugin.
2. Create an account at [dashboard.zenobank.io](https://dashboard.zenobank.io/).
3. Add a wallet address, or connect Binance Pay or Bybit Pay.
4. Open Integrations → Easy Digital Downloads in the dashboard, click Connect and copy the API key.
5. In WordPress, go to Downloads → Settings → Payments → Zeno, paste the API key and save.
6. Enable Zeno Crypto Checkout under Downloads → Settings → Payments → General.

== Frequently Asked Questions ==

= Does it work with Easy Digital Downloads Pro? =

Yes, with both the free version and Easy Digital Downloads (Pro).

= When does my customer get their download? =

As soon as the payment is confirmed. The order is completed automatically and Easy Digital Downloads sends the purchase receipt with the download links.

= What if the customer pays less than the total? =

The order is not completed, so nothing is delivered until the full total is paid.

= What if they send a different token or use another network? =

The payment is still detected, as long as the token and network are supported.

= Do I need to verify my identity? =

No. There is no KYC.

= Do I need a Binance or Bybit merchant account? =

No. Your personal account is enough, and payments go straight to it.

= How do I get help? =

Write to us at [zenobank.io/support](https://zenobank.io/support). We answer 24/7.

== Screenshots ==

1. Choosing a token and network, or Binance Pay, at checkout.
2. Paying on-chain with the address, a QR code or a browser wallet.
3. Paying with Binance Pay.
4. Your Zeno Bank dashboard.
5. Every checkout and its status.
6. Choosing custodial or non custodial wallets.
7. The Zeno settings in Easy Digital Downloads.

== Changelog ==

= 1.0.4 =
* New: extra checks before an order is marked as paid. The payment is confirmed with Zeno Bank and matched against the full order total
* Orders that are already paid or refunded keep their status when a payment update arrives
* Duplicate payment notifications no longer complete the same order twice
* Orders now link the Zeno checkout ID to the checkout in the Zeno Bank dashboard
* Tested up to WordPress 7.2

= 1.0.3 =
* Fixed payments not being confirmed on multisite subsites after network activation
* Requests to the Zeno API now send a User-Agent with the plugin, WordPress, Easy Digital Downloads and PHP versions
* Tested up to WordPress 7.1

= 1.0.2 =
* Declared compatibility with WordPress 7.0

[Full changelog](https://plugins.trac.wordpress.org/browser/zeno-crypto-checkout-for-easy-digital-downloads/trunk/changelog.txt)

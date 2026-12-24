# Third-party licence inventory

Generated from the files actually present in
`/Users/imac/CRM_Eval/dolibarr/htdocs/includes/` and the Dolibarr root
on 2026-12-17.

## Core product

| Component | Licence | Evidence |
|---|---|---|
| Dolibarr ERP & CRM 24.0.4 | **GPLv3** | `COPYING` (GNU General Public License v3) + `COPYRIGHT` at repo root |

## Bundled PHP / JS libraries

| Library | Licence | Licence file found |
|---|---|---|
| Psr simple-cache | MIT | `includes/Psr/simple-cache/LICENSE.md` |
| GeoPHP | GPL | `includes/geoPHP/LICENSE` |
| JsGantt | (see licence file) | `includes/jsgantt/LICENSE` |
| Markrogoyski math-php | MIT | `includes/markrogoyski/math-php/LICENSE.txt` |
| Maximebf DebugBar | (see licence file) | `includes/maximebf/debugbar/LICENSE` |
| Mike42 escpos-php | MIT | `includes/mike42/escpos-php/LICENSE.md` |
| MobileDetect | MIT | `includes/mobiledetect/mobiledetectlib/LICENSE` |
| Parsedown | MIT | `includes/parsedown/LICENSE.txt` |
| PHP-IBAN | LGPL | `includes/php-iban/LICENSE` |
| PhpSpreadsheet | MIT | `includes/phpoffice/phpspreadsheet/LICENSE` |
| Sabre (composer shim) | (see licence file) | `includes/sabre/composer/LICENSE` |
| Stripe PHP | MIT | `includes/stripe/stripe-php/LICENSE` |
| SwiftMailer Lexer | (see licence file) | `includes/swiftmailer/lexer/LICENSE` |
| Symfony VarDumper | (see licence file) | `includes/symfony/var-dumper/LICENSE` |
| TCPDF (tecnickcom) | LGPL | `includes/tecnickcom/tcpdf/LICENSE.TXT` |
| Webklex PHP-IMAP | MIT | `includes/webklex/php-imap/LICENSE(.md)` |
| Roboto font | Apache 2.0 | `includes/fonts/LICENSE-Roboto.txt` |
| Ace editor | (see licence file) | `includes/ace/LICENSE` |
| jQuery | MIT | `includes/jquery/` |
| odtPHP | GPL | `includes/odtphp/` |

Libraries present without a bundled licence file in the snapshot
(`nusoap`, `restler`, `printipp`, `OAuth`, `geoip2`, `leaflet`): each of these has a
well-known upstream licence (mostly LGPL/MIT). Before shipping, open each one and
copy the exact licence text into this file — do not rely on this note.

## Why the LGPL/dual entries matter

LGPL libraries (PHP-IBAN, TCPDF) and the GPL entry (GeoPHP, odtPHP) are
**already compatible** with shipping the product under GPLv3, so no separate
obligation is triggered. MIT and Apache-2.0 libraries only require that their
licence text and copyright notice are retained — they do not affect your
ability to brand and sell the product.

## Notes for the SEEF Ops distribution

1. Keep every one of these licence files in the shipped package. Do not delete
   or reorganise `htdocs/includes/`.
2. Add a short paragraph to `NOTICE.txt` for each library you add yourself.
3. If you add a new third-party library later, record it here **before** shipping.
   An accurate inventory is the cheapest form of licence compliance there is.

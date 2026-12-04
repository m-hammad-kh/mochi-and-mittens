# Storefront verification

Checked on 4 December 2026 with Apache Friends XAMPP on Windows, PHP 8.2, and its MariaDB server. The browser checks used desktop, tablet, and phone widths. Only synthetic accounts, messages, and order records were used.

| Area | Input or action | Expected | Observed | Result |
| --- | --- | --- | --- | --- |
| Home | Next, previous, and slide selector | Each control displays the chosen slide | All three slides could be selected | Pass |
| Featured products | Open Home with the seed imported | Four featured plushies from MySQL | Four featured cards displayed | Pass |
| Shop | Open Shop, select Pocket Kittens, and search for Mochi | Twelve total products and one matching search result | The category narrowed the list, and searching Mochi left one card | Pass |
| Cart | Add Mochi, increase quantity to two, reload | Quantity persists and subtotal is Rs. 2,980.00 | Both quantity and total survived the reload | Pass |
| About | Visit the team section | Seven role slots with images | Seven placeholder cards displayed | Pass |
| Journal | Open the listing and select one story | Six dated posts from MySQL and a detail page | All six cards appeared and the selected story opened | Pass |
| Contact validation | Submit with all fields empty | Errors appear and fields keep their accessible labels | Five errors appeared and the Name field kept its label | Pass |
| Contact storage | Submit a filled sample message | Confirmation appears and admin can read the message | Confirmation displayed and the message appeared in admin | Pass |
| Contact map | Open Contact while online | Embedded map and location link | Google Map loaded with the Islamabad location | Pass |
| Checkout sign-in | Choose checkout while signed out | Sign-in required and checkout resumes afterward | Login reopened checkout with the cart intact | Pass |
| Registration | Submit a synthetic customer name, email, phone, address, and password | PHP creates a customer account | New account reached its signed-in view | Pass |
| Checkout persistence | Place an order for two Mochi plushies | Order and items save successfully and cart clears | Order appeared after reload, and the cart showed zero items | Pass |
| Repeat checkout | Resubmit the same completed checkout form | One order only | Old submission token was rejected | Pass |
| Admin access | Visit admin as a guest and as a customer | Access request is denied for both | The guest was sent to sign-in and the customer got an access message | Pass |
| Admin catalog | Create, edit, and remove a temporary product | Catalog reflects each change | All three actions returned confirmation and the temporary product was removed | Pass |
| Responsive layout | Check Home at 1440, 800, and 390 px browser widths | No horizontal page overflow and a working mobile menu | Layout stayed within the viewport and mobile navigation opened the chosen page | Pass |

After the code cleanup, the rendered HTML matched on 12 routes after ignoring whitespace and per-session form tokens. The stylesheet was byte-for-byte identical. In the browser, the slider, category filter, price sort, search, cart persistence, checkout, and contact form passed again. The new order and its items appeared for the ordering customer and the administrator. A second customer’s order history stayed empty.

Screenshots are in [the README](../README.md#screenshots). The test order and contact message were removed from the temporary database, and the plushie stock was restored.

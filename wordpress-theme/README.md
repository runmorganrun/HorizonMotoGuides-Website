# Horizon Moto Guides – WordPress theme

This theme is the Horizon Moto Guides site rebuilt for WordPress. It looks the same as the original site, but you can edit every tour, route, guide, mountain pass, article and page section in WordPress admin without touching code.

## 1. Set up WordPress on Spaceship

1. In your Spaceship account, open **Hosting Manager** for your web hosting plan and make sure your domain is connected to it.
2. Use the **WordPress installer** in Hosting Manager to install WordPress on your domain. Write down the admin username and password you choose.
3. Go to `https://your-domain.com/wp-admin` and log in.

## 2. Install the theme

1. Get the theme file `horizon-moto.zip`. To build it, run `python3 tools/build_wp_theme.py` from the project folder. The file is created at `.tmp/horizon-moto.zip`.
2. In WordPress, go to **Appearance → Themes → Add New Theme → Upload Theme**.
3. Choose `horizon-moto.zip`, click **Install Now**, then **Activate**.
4. Activation adds your content automatically. To check that everything is in place, go to **Appearance → Horizon Moto Setup**. It lists each page and content type. If anything is missing or not set up, click **Run import / repair**. This never deletes or overwrites your edits, and is safe to run again any time. If theme pages are missing, a yellow notice in the admin also links to this screen. The import:
   - creates the pages Home, Tours, Booking, Blog, Guides, Suggest a Ride, and a private Admin Dashboard
   - adds all 6 tours, 5 top routes, 3 guides, 29 mountain passes and 6 blog articles
   - sets Home as the homepage and Blog as the posts page
   - creates the main menu
   - switches links to the "Post name" style, which the route pages need

## 3. Finish setup (about 10 minutes)

1. **Contact details and form email:** go to **Appearance → Customize → Horizon Moto Settings**.
   - **Contact details**: address, phone, public email, hours and the support line.
   - **Footer and social**: footer text, Instagram and Facebook links. The social links stay hidden until you add them.
   - **Form emails**: where booking requests and ride suggestions are sent. If you leave this blank, they go to the WordPress admin email.
2. **Test both forms.** Submit a test booking on the Booking page and a test suggestion on the Suggest a Ride page, then check that the emails arrive.
   - Shared hosting email often lands in spam or never arrives. If that happens, install the free **WP Mail SMTP** plugin and connect it to your email account, e.g. Spacemail or Google Workspace.
3. **Replace the stock photos.** Every tour, route, guide and article currently uses a stock photo from Unsplash. To use your own, open the item and set its **Featured image**. The homepage background is the Featured image of the **Home** page.

## 4. Where to edit what

| To change… | Go to… |
|---|---|
| Tours (name, price, type, region, description, "i" tooltip, photo, order) | **Tours** in the admin menu |
| Top Routes (the footer list and each route's page) | **Top Routes** |
| Guides | **Guides** |
| Mountain passes: status (Open / Advisory / Closed), description, history, photo, season | **Mountain Passes** |
| Blog articles and categories | **Posts** |
| Home page hero, stats, pricing cards, "Why ride with us", testimonials | **Pages → Home**, in the "Home page sections" box below the editor |
| Page titles and intro text (Tours, Booking, Guides, Blog, Suggest a Ride) | **Pages →** that page. The title is the big heading and the page text is the intro under it. |
| Tours page steps, Booking page cards and FAQ, Guides page safety cards, Suggest a Ride features and stats | **Pages →** that page, in the sections box below the editor |
| Dashboard tiles, advisory notice, policies | **Pages → Mission Telemetry & Fleet Control** |
| Header and footer menu | **Appearance → Menus** (Main menu) |
| Contact details, social links, form email | **Appearance → Customize → Horizon Moto Settings** |
| Passes list page text (label, heading, introduction, note) | **Appearance → Customize → Horizon Moto Settings → Mountain Passes page** |

**Display order:** tours, routes and guides appear in the order set by **Order** in the "Page Attributes" box on each item's edit screen, lowest number first. The home page shows the first 4 tours.

### "One item per line" fields

Many section fields hold a list. Put each item on its own line and separate the parts with a `|` character. For example, the FAQ field:

```
Can I create my own custom route? | Absolutely. Our guides can build a custom itinerary around your preferred roads and pace.
How do I pay for my reservation? | Our team will confirm your booking and share secure payment options.
```

The help text under each field says which parts it expects. To remove an item, delete its line. To add one, add a line.

## 5. About bookings

The Booking page sends you an **email request** with the tour, preferred date, name (as on ID), email, number of riders, skill level and notes. No payment is taken online. You confirm each booking and arrange payment yourself. You can add an online booking and payment plugin later. The tour cards' "Reserve your spot" buttons already preselect the right tour on the booking form.

## 6. The private Admin Dashboard

The "Mission Telemetry & Fleet Control" page is set to **Private**, so only logged-in editors and administrators can see it. They see an **Admin Dashboard** link in the site header. Its buttons open the WordPress editors for passes, tours and the dashboard itself.

## 7. Maintenance mode and countdown

The theme has its own maintenance page in the site's style, with an optional countdown. Set it up in **Appearance → Customize → Horizon Moto Settings → Maintenance mode**:

- **Turn on maintenance mode**: visitors see the maintenance page. While you're logged in you still see the normal site, and an orange **Maintenance mode ON** item in the admin bar reminds you it's on.
- **Back online at**: the date and time the countdown runs to, in the site time zone (Settings → General). Leave it blank to hide the countdown.
- **Turn the site back on when the countdown ends**: if checked, the site goes live automatically at that time, and anyone sitting on the maintenance page is taken to the site. If unchecked, the page says "Check back in a few minutes" until you turn maintenance mode off.
- **Small label, Heading, Message, Background image**: the text and photo on the page. The phone, email and social links come from the Contact details and Footer settings.

To see the page as visitors do, use **Maintenance mode ON → Preview maintenance page** in the admin bar.

Visitors get an HTTP 503 "back soon" response, so search engines won't drop your pages. Saving a change to maintenance mode clears the LiteSpeed page cache automatically, so visitors never get a stale copy of either the maintenance page or the live site.

If the separate **Maintenance** plugin is installed, deactivate it so the two don't conflict.

## 8. Mountain Passes pages

Each of the 29 mountain passes has its own public page at `/pass/<name>/`, laid out like the Top Routes pages. A pass page shows the road and range, the status badge, a description, a stats bar (summit elevation, the towns it connects, typical season), a photo with its credit, the pass's history, and links to the next higher and lower passes. The list of all passes is at `/passes/`, highest first, with filter buttons for Open, Advisory and Closed. It is linked from **Passes** in the main menu (between Booking and Blog), from the footer under Top Routes, and from the private dashboard. The theme adds the Passes menu item once when you update; you can move or remove it in **Appearance → Menus** like any other item, and it won't be added back.

To change the text on the Passes list page (the label, heading, introduction and the note under the cards), go to **Appearance → Customize → Horizon Moto Settings → Mountain Passes page**. In the introduction, `{count}` shows the current number of passes.

To edit a pass, go to **Mountain Passes** and open it. The **Pass details** box holds every field. Changing **Status** updates the pass page, the list and the dashboard together. Use **Status note** for short updates like "Closed for winter, reopens late May".

**Photos:** each pass starts with a freely licensed photo from Wikimedia Commons, and its credit appears on the photo. The license requires that credit, so keep it. To use your own photo, set the pass's **Featured image** and clear the **Photo credit** field.

When you update an existing site to this theme version, the descriptions, history, seasons and photos are added to your existing passes automatically. Only empty fields are filled, so nothing you have edited is overwritten. **Run import / repair** does the same.

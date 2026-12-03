# WP Staff Profiles

A WordPress plugin that adds two blocks for showing staff: a single profile card and a team gallery. The details come from WordPress user accounts, so each person is entered once and can be shown on any page.

Version 1.3.3

## What it does

- Adds a "Staff Profile" section to each user's profile screen in the WordPress admin, with these fields:
  - Profile photo, chosen from the media library
  - Position / title
  - Professional bio
  - Skills and qualifications, one per line
  - Relevant experience, one item per line
  - Links for LinkedIn, X (Twitter), Facebook, Instagram, GitHub and a personal website
- The name on a card is the user's WordPress display name. The plugin has no name field of its own.
- Adds a **Staff Profile** block that shows one person as a card. It has six layouts: Horizontal, Stacked Centered, Banner / Cover, Compact Sidebar, Minimal, and Compact Row + Bio.
- Adds a **Staff Gallery** block that shows several people in a grid. You pick the people, set their order, choose 2 to 4 columns and add an optional heading.
- Both blocks have switches to show or hide the bio, skills, experience and social links. Two layouts of the Staff Profile block ignore some of them. See Limits.
- Both blocks can add schema.org `Person` structured data (JSON-LD) for each person shown. It includes the name and, where filled in, the position, bio, photo, skills, social links and a company name you type into the block. Experience is never included. This is switched on by default and can be switched off for each block.
- If a person has no profile photo, their WordPress avatar is used.
- The blocks are drawn by PHP each time the page loads, so a change to a user's profile shows on every page that uses the blocks without editing those pages.
- Cards fade in as they scroll into view. The fade is skipped for visitors whose device is set to reduce motion.
- The cards have dark colours for themes that put a `dark` or `is-dark-theme` class on the page. Without those classes the cards follow the visitor's system dark mode setting, unless the page has an `is-light-theme` class.

## What it needs

The plugin header states:

- WordPress 6.0 or later
- PHP 7.4 or later

The block editor must be in use, as the plugin has no shortcodes or widgets.

## How to install

1. Download this repository as a ZIP file, or clone it.
2. Put the `wp-staff-profiles` folder in `wp-content/plugins/`.
3. Activate **WP Staff Profiles** on the Plugins screen.

No build step is needed. The compiled block files are in the `build/` folder.

## How to use it

1. Go to **Users**, edit a user, and fill in the **Staff Profile** section. Save the profile.
2. Edit a page or post in the block editor.
3. Add the **Staff Profile** block and select a user, or add the **Staff Gallery** block and tick the users to include.
4. Use the block sidebar to choose the layout, what content to show, and whether to add the structured data.

## Limits

- Staff must be WordPress users. There is no separate staff list.
- The user picker lists every user on the site by display name. It has no search and no filter by role. Any logged-in user who can edit posts can see this list and the staff profile fields of any user in the block editor. Email addresses are not included.
- There is no settings screen. The card colours are set as CSS custom properties in the stylesheets and can only be changed with your own CSS.
- In the Staff Profile block, the Minimal layout hides the bio, skills and experience whatever the switches say. The Compact Row + Bio layout hides skills and experience whatever the switches say.
- The structured data ignores the show and hide switches. It holds the full bio, every skill and every social link, even when the card hides them or cuts them short.
- In the gallery, the bio is cut at 200 characters, skills at 5 and experience at 3 items. The single profile card shows them all.
- The gallery shows 2 columns on screens narrower than 1024 pixels and 1 column on screens narrower than 600 pixels, whatever number of columns you chose.
- The gallery preview in the block editor is simpler than the live page. It cuts the bio at 120 characters and shows no skills or experience.
- In the block editor preview of both blocks, social links appear as text labels. The icons appear on the front end only.
- When a person has no profile photo, the picture address comes from WordPress's avatar function. With WordPress's standard avatar settings that is a Gravatar address, which contains a scrambled form (a hash) of the user's email address. The plugin does not output the email address itself.
- No translation files are included. Text in the block editor and in the profile screen script is not set up for translation.
- The cards are hidden until the fade-in script runs, except where the device is set to reduce motion.
- Deleting the plugin does not remove the profile data saved against users.
- The stated minimum WordPress version has not been tested for this release. Both blocks declare block API version 3, which WordPress introduced in version 6.3. Whether the blocks work on WordPress 6.0 to 6.2 is not confirmed.

## For developers

The block source is in `src/`. The files WordPress loads are in `build/` and `assets/`. To rebuild after changing `src/`, run `npm install` and then `npm run build`.

The plugin registers two REST routes for the block editor, `wsp/v1/users` and `wsp/v1/user/<id>`. Both require the `edit_posts` capability.

Profile data is stored as user meta with these keys: `wsp_photo_id`, `wsp_position`, `wsp_bio`, `wsp_skills`, `wsp_experience`, `wsp_linkedin`, `wsp_twitter`, `wsp_facebook`, `wsp_instagram`, `wsp_github`, `wsp_website`.

## Social icons

The six social icons are inline SVG code in `includes/class-wp-staff-profiles.php`. Their origin is not recorded in the source files. The LinkedIn, X, Facebook, Instagram and GitHub logos are trademarks of their owners.

## Licence

GPL-2.0-or-later. The `LICENSE` file holds a short licence notice. The full licence text is at https://www.gnu.org/licenses/gpl-2.0.html.

This plugin is provided as is, with no warranty. Report bugs as GitHub issues at https://github.com/duellingpixels/wp-staff-profiles/issues

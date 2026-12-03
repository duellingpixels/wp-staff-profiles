=== WP Staff Profiles ===
Tags: staff, team, profiles, blocks, schema
Requires at least: 6.0
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.3.3
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Blocks for staff profile cards and team galleries, filled from WordPress user profiles.

== Description ==

WP Staff Profiles adds two blocks to the block editor: a single staff profile card and a team gallery. The details come from WordPress user accounts, so each person is entered once and can be shown on any page.

What it does:

* Adds a "Staff Profile" section to each user's profile screen, with a profile photo, position, bio, skills, experience, and links for LinkedIn, X (Twitter), Facebook, Instagram, GitHub and a personal website.
* The name on a card is the user's WordPress display name. The plugin has no name field of its own.
* Staff Profile block: shows one person as a card, with six layouts (Horizontal, Stacked Centered, Banner / Cover, Compact Sidebar, Minimal, Compact Row + Bio).
* Staff Gallery block: shows several people in a grid. You pick the people, set their order, choose 2 to 4 columns and add an optional heading.
* Both blocks have switches to show or hide the bio, skills, experience and social links. Two layouts of the Staff Profile block ignore some of them. See Limits.
* Both blocks can add schema.org Person structured data (JSON-LD) for each person shown. It includes the name and, where filled in, the position, bio, photo, skills, social links and a company name you type into the block. Experience is never included. This is on by default and can be switched off for each block.
* If a person has no profile photo, their WordPress avatar is used.
* The blocks are drawn by PHP each time the page loads, so a change to a user's profile shows on every page that uses the blocks.
* Cards fade in as they scroll into view. The fade is skipped for visitors whose device is set to reduce motion.
* Dark colours are used when the theme puts a `dark` or `is-dark-theme` class on the page, or when the visitor's system is set to dark mode and the page has no `is-light-theme` class.

Limits:

* Staff must be WordPress users. There is no separate staff list.
* The user picker lists every user on the site by display name, with no search and no filter by role. Any logged-in user who can edit posts can see this list and the staff profile fields of any user in the block editor. Email addresses are not included.
* There is no settings screen. Card colours can only be changed with your own CSS.
* In the Staff Profile block, the Minimal layout hides the bio, skills and experience whatever the switches say. The Compact Row + Bio layout hides skills and experience whatever the switches say.
* The structured data ignores the show and hide switches. It holds the full bio, every skill and every social link, even when the card hides them or cuts them short.
* In the gallery, the bio is cut at 200 characters, skills at 5 and experience at 3 items.
* The gallery shows 2 columns on screens narrower than 1024 pixels and 1 column on screens narrower than 600 pixels, whatever number of columns you chose.
* The gallery preview in the block editor is simpler than the live page. It cuts the bio at 120 characters and shows no skills or experience.
* In the block editor preview of both blocks, social links appear as text labels. The icons appear on the front end only.
* When a person has no profile photo, the picture address comes from WordPress's avatar function. With WordPress's standard avatar settings that is a Gravatar address, which contains a scrambled form (a hash) of the user's email address.
* No translation files are included.
* The cards are hidden until the fade-in script runs, except where the device is set to reduce motion.
* Deleting the plugin does not remove the profile data saved against users.
* The stated minimum WordPress version has not been tested for this release. Both blocks declare block API version 3, which WordPress introduced in version 6.3. Whether the blocks work on WordPress 6.0 to 6.2 is not confirmed.

The six social icons are inline SVG code in the plugin. Their origin is not recorded in the source files. The LinkedIn, X, Facebook, Instagram and GitHub logos are trademarks of their owners.

This plugin is provided as is, with no warranty. Report bugs as GitHub issues at https://github.com/duellingpixels/wp-staff-profiles/issues

== Installation ==

1. Put the `wp-staff-profiles` folder in `wp-content/plugins/`.
2. Activate WP Staff Profiles on the Plugins screen.
3. Go to Users, edit a user, fill in the Staff Profile section and save.
4. In the block editor, add the Staff Profile block and select a user, or add the Staff Gallery block and tick the users to include.

No build step is needed. The compiled block files are in the `build/` folder.

== Frequently Asked Questions ==

= Where is the staff information kept? =

In user meta, saved against each WordPress user. The keys all start with `wsp_`.

= Does it show email addresses? =

No. The blocks and the plugin's REST routes do not output user email addresses. When a person has no profile photo, WordPress supplies an avatar address. With standard settings that is a Gravatar address, which contains a scrambled form (a hash) of the email address.

= Can I change the colours? =

Only with your own CSS. The colours are CSS custom properties that start with `--wsp-`.

== Changelog ==

= 1.3.3 =
* Removed the user's email address from the data sent to the block editor. The editor did not use it.
* Set one version number across the plugin files.
* Updated the author and licence details in the plugin header and package file.
* Replaced the example company name shown in the Company Name field.
* Added README.md, readme.txt and LICENSE.

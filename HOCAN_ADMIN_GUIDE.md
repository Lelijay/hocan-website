# HOCAN admin guide

How to sign in and publish news on the HOCAN website.

## Reaching the admin panel

Local development: http://127.0.0.1:8123/admin
Once the site is deployed: https://hocan.org/admin

You will land on a sign-in page with the HOCAN crest. Any admin page also
redirects there when you are not signed in.

## Signing in

The first administrator account was created during setup:

    Email:    admin@hocan.org
    Password: stored in storage/app/admin-initial-password.txt

Read that file, sign in, then change the password immediately (see below) and
delete the file once you have done so.

## Changing your password

Profile menu, bottom left of the panel, then Profile. Change the password there.
The same menu holds the sign-out button.

## What the panel contains

News
    The articles shown on the public News page. You can create, edit and delete
    them, and open any article on the live site from the row menu.

Projects
    The programme pages (Child Protection, SGBV, Women Empowerment, Education
    Support and the rest). Each one has its own page, and you control the
    heading, the photograph behind the top band, the body text and the
    "Key activities" list.

Donations
    A read-only list of pledges and payments: reference, amount, status, method,
    phone and dates. Nothing here can be edited or deleted, because these are
    financial records. Pledges appear the moment someone submits the donation
    form, with status "pending" until the gateway confirms the money.

Page text
    The headings and paragraphs on the About, Contact and Donation pages, and
    the section headings on the home page. One row per piece of wording, grouped
    by page, with a filter at the top. Open a row, change the text, save, and
    the change appears on the website immediately.

## Editing page wording

1. Choose Page text on the left.
2. Use the Page filter to show only the page you are working on, for example
   About page.
3. Open the row whose description matches what you want to change. The row
   shows the current wording, so you can confirm you have the right one.
4. Change the text and press Save.
5. Reload the website to see it.

Rows marked as rich text open a small editor with headings, bold and lists;
plain rows are a simple box. New wording cannot be created from here, and rows
cannot be deleted - that is deliberate, because each row is wired to a spot in
the design. If you need a completely new section, that is a development task.

## Editing a programme page

1. Choose Projects on the left, then open the programme you want.
2. Page heading:
   - Title: the name of the programme. It also fills in the web address for a
     new page, which is why the address field is only editable on creation.
   - Heading (optional): what appears in large type in the top band. Leave it
     empty to simply use the title.
   - Short description: one or two lines, shown under the heading and on the
     projects list.
   - Background image: upload a landscape photograph and it is placed behind
     the purple band at the top of that page. Leave it empty and the page uses
     the purple background with the standard photograph.
3. Page content: the main text, with headings, bold text, lists and links from
   the toolbar. Anything that is not ordinary formatting is removed when you
   save, as a safeguard.
4. Key activities: type an activity and press Enter for each one; they become
   the bullet list under the text.
5. Publishing:
   - Visible on the website: switch off to draft a page without unpublishing
     it from the panel.
   - Position in the list: lower numbers appear first. You can also drag rows
     in the Projects list to reorder them.
6. Press Save. Use View on site in the row menu to check the page.

To add a programme, press New project on the Projects screen. To remove one,
use Delete in the row menu - or switch off Visible if you only want it hidden
for a while.

## Publishing a news article

1. Sign in, then choose News on the left.
2. Press New news.
3. Fill in the form:
   - Title: the headline. The web address (slug) is filled in automatically
     from the title, for example new-rescue-centre-opens-in-nakuru.
   - Published date: defaults to today. An article dated in the future stays
     hidden from the public site and from anyone who guesses its address until
     that date arrives.
   - Featured image: optional. Landscape photos work best, roughly 1600 x 900.
     The image appears on the News list and at the top of the article.
   - Content: the article body. Use the toolbar for headings, bold text, lists
     and links. Paste as plain text if formatting looks strange.
4. Press Create. The article is live immediately if the published date is today
   or earlier.

To fix a mistake, open News, use the row menu and choose Edit. To take an
article down, use Delete, or edit it and set the published date to a future
date.

The row menu also has View on site, which opens the public page for that article
in a new tab so you can check it.

## Adding another administrator

On the server, from the project folder:

    php artisan hocan:make-admin someone@hocan.org

If the account exists it is promoted to administrator. If it does not, the
command creates it and prints a generated password; change it at first sign-in.

To create an account you can later promote, use the normal registration form
(if registration is enabled for the site) or let the command create it.

## Who can get in

Only accounts with the administrator flag can open /admin. Any other signed-in
account is refused with a 403 page, and visitors who are not signed in are sent
to the sign-in screen.

## Housekeeping

- News images are stored in storage/app/public/news and served from
  /storage/news. The public link (public/storage) must exist on any server; it
  is created with `php artisan storage:link`.
- Do not share the administrator password by email or chat. Add a separate
  account for each person who needs access, so removing someone is a matter of
  clearing their flag.

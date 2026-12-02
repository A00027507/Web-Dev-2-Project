# Book Sanctuary — Design Document

## Project overview

Book Sanctuary is a small library catalogue website. Visitors can sign in or register. Signed-in users can browse the catalogue, search by title or author, filter by category, reserve an available book, view their reservations and remove a reservation.

The design gives these existing tasks a consistent visual structure. It keeps the PHP pages, database connection, SQL schema and current page routes in place.

## Design aims

- Make the library catalogue feel calm, welcoming and easy to scan.
- Give forms, tables, feedback and navigation a consistent appearance.
- Make the key actions clear on desktop and on narrow screens.
- Keep text readable and controls usable with a keyboard or touch screen.

## Visual identity

The visual direction pairs a warm paper-like background with deep blue-green navigation and a restrained botanical green accent. Rounded white panels distinguish content from the page background, while fine borders and soft shadows provide separation without adding clutter.

| Use | Colour | Hex value |
|---|---|---|
| Main text and header | Deep ink navy | `#183348` |
| Main action and links | Library teal | `#2F7068` |
| Hovered action | Dark teal | `#245951` |
| Page background | Warm paper | `#F5F2E9` |
| Content panels | Soft white | `#FFFEFA` |
| Table headings and quiet highlights | Pale sage | `#E8F0EB` |
| Small decorative accent | Terracotta | `#A9573F` |
| Error feedback | Deep red | `#9A3F35` |
| Success feedback | Forest green | `#246548` |

Headings use Georgia with a serif fallback to give the book catalogue a literary character. Body copy and controls use the system sans-serif fonts available on the device, which keeps labels and data easy to read.

## Shared layout and navigation

Every page uses the same dark header with the Book Sanctuary name and a small star mark. Public pages show links to Login and Register. Signed-in pages show the current username and links to Home, Search, My Books and Sign out. The navigation wraps onto additional lines on small screens.

Page content sits in a centered column with a maximum width for desktop reading. Content sections use white panels with consistent spacing, rounded corners and a subtle shadow. A muted footer closes each page and displays the current year.

## Page layouts

### Login — `index.php`

The sign-in form sits in a white content panel below a short welcome heading and explanation. Username and password fields are labelled and full width. Incorrect usernames and passwords appear as clear error feedback in the form panel.

### Registration — `pages/register.php`

The account form is arranged as a single column so labels remain close to their fields. It preserves the existing account fields, password-length guidance and ten-digit mobile validation. Telephone uses a telephone input so a leading zero is retained and a numeric keypad can be offered on phones. Validation and database feedback use the same error and success message styles as the rest of the site.

### Home catalogue — `pages/home.php`

The home page begins with a short discovery heading and introduction, followed by the catalogue table. The table keeps the existing ISBN, title, author, edition, year, category and reservation status fields. The table header has a pale sage fill, rows alternate subtly, and cell spacing improves scanning.

### Search — `pages/search.php`

Search and category selection share a panel above the results. On wide screens, the search field, category dropdown and action button appear together. On phones, they stack in a single column. Existing filtered results and pagination remain visible in the results section, with the table contained in a horizontally scrollable panel when it exceeds the screen width.

### My Books — `pages/mybooks.php`

The reservation list uses the shared table treatment, including the reserved date and a clear Remove action. When there are no reservations, the existing empty-state message remains in the content panel.

### Reserve and remove confirmations — `pages/add_mybook.php` and `pages/remove_mybook.php`

Confirmation text and actions sit inside a content panel. The main action is styled as a filled button, while Cancel remains a text link. Confirmation pages retain the existing form submissions and reservation logic.

### Sign out — `pages/logout.php`

The sign-out question and actions sit in the same panel style as other confirmation pages. The signed-in username remains visible in the shared navigation and confirmation text.

## Usability and accessibility

- Every form field retains a visible label.
- Keyboard focus is emphasized with a contrasting outline.
- Buttons have clear text labels, generous touch height and a visible hover state.
- Errors and success messages use both text and distinct colours.
- Tables keep their column labels and remain readable through horizontal scrolling on narrow screens.
- The site uses responsive viewport metadata and flexible widths instead of fixed desktop page dimensions.

## Responsive decisions

At tablet widths, the header and navigation stack and navigation links can wrap. The main content narrows to the available screen width. Search controls change from a row to a vertical form, while buttons expand to the full available width on small phones. Content panels reduce their padding at the narrowest breakpoint. Long catalogue rows scroll horizontally instead of forcing the entire page to become wider than the screen.

## Implementation and verification

Shared presentation rules are in `assets/css/style.css` and linked from the root login page and the pages in `pages/`. The styling uses plain CSS and does not require a framework or external font service. The existing PHP and MySQL page functions and folder layout are retained.

The uploaded project archive did not contain a separate assignment-brief file. The related Project Requirements Review conversation describes the design task as improving the website's design and usability and including a design document; this document records the design that was implemented. PHP syntax checks are run on every PHP file in the updated project. No XAMPP runtime test is claimed.

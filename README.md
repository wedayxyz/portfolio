# Student Portfolio Website

A simple one-page student portfolio built with HTML5, CSS3, and vanilla JavaScript. It has no framework, dependencies, or build process.

## Run the website

For the static portfolio, open `index.html` in a modern web browser or serve this folder with a local web server. To use the PHP Library Information System link, start Apache and MySQL in XAMPP and open the portfolio at `http://localhost/portfolio/`; opening the HTML file directly or using a static-only server cannot run PHP.

## Folder structure

```text
portfolio/
├── index.html
├── css/
│   └── style.css
├── js/
│   └── script.js
├── images/
│   ├── profile/
│   ├── projects/
│   └── tech-stack/
└── README.md
```

## Add your images and logos

The page starts with styled image placeholders so it does not show broken-image icons. To use your own files, place them here:

- Profile picture: `images/profile/profile-placeholder.jpg`
- Project pictures: `images/projects/project-1.jpg`, `project-2.jpg`, and `project-3.jpg`
- Technology logos: `images/tech-stack/html.png`, `css.png`, `javascript.png`, `php.png`, and `mysql.png`

The profile and project areas are currently styled placeholder elements in `index.html`. Replace each placeholder element with an `<img>` element that points to the corresponding file. For example:

```html
<img src="images/profile/profile-placeholder.jpg" alt="Portrait of [YOUR FULL NAME]">
```

For the technology cards, replace the `Logo` text inside each `.tech-logo` element with an image, and give it useful alternative text. The image folders are ready for these files; no random images or logos are included.

## Customize your information

- In `index.html`, replace `[YOUR FULL NAME]`, `[YOUR AGE]`, `[YOUR ADDRESS]`, `[YOUR COURSE]`, `[YOUR YEAR LEVEL]`, `[YOUR SCHOOL NAME]`, and `[YOUR EMAIL ADDRESS]` with your details.
- Update the email links and GitHub, LinkedIn, and Instagram URLs with your own contact information.
- Edit each project title, description, and technology list in the Projects section. Replace its `href="#projects"` with the real project URL when one is available.
- The skill names and percentages are shown in the About Me section. Update both the visible percentage and progress bar width/`aria-valuenow` together if your skills change.
- The contact form is a front-end demonstration. It validates the fields and displays feedback in the browser but does not send email. A backend would be needed for real submissions.

## Files

- `index.html` contains the page content and semantic structure.
- `css/style.css` contains the dark theme, layouts, and responsive rules.
- `js/script.js` controls the mobile menu, active navigation link, form feedback, and current footer year.

## Library Information System project

The Projects section links to a PHP/MySQL CRUD app in `projects/library-system/`. It uses PHP and PDO, so open it through Apache/PHP (for example, with XAMPP) rather than the VS Code Live Server extension. See `projects/library-system/README.md` for database setup and deployment notes. Static-only hosting such as GitHub Pages cannot run this PHP project.

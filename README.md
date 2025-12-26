# website-boilerplate
Standard boilerplate for HTML, CSS, JavaScript and PHP websites.

Includes:
- Hot Reload with Browser Sync
- SASS
- PHP Templates

## Hot Reload
### Setup
`npm install`
### Start PHP Server
`cd public`
`php -S localhost:8000 router.php`
### Start Browser Sync and SASS watch
`# In a new terminal in the root directory`
`npm run dev`

## Generate styles  
`sass --watch src/scss/site.scss public/assets/css/site.css`

## Layers
| Layer         |   Purpose                         |
| ------------- |   ------------------------------- |
| reset         |	normalize / reset styles        |
| base          |	body, typography, root vars     |
| layout        |	grid, header, footer, wrappers  |
| components    |   buttons, cards, forms           |
| pages         |	page-specific tweaks            |
| utilities     |	helpers (.hidden, .text-center) |
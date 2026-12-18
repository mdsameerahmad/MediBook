# Local Lighthouse review

Lighthouse 13.9.0 ran in headless Chrome using the default mobile simulation on http://127.0.0.1:8088/. The baseline used 7f80c10. These are single runs per URL per build, not medians or production field data. Scores use a 100-point scale. LCP and FCP are seconds, CLS is unitless. Values show before → after.

| Route | Performance | Accessibility | Best practices | SEO | LCP | FCP | CLS |
|---|---|---|---|---|---|---|---|
| / | 80 → 93 | 100 → 100 | 100 → 100 | 61 → 69 | 4.41 → 2.77 | 2.41 → 2.36 | 0 → 0 |
| /doctors/ | 80 → 94 | 100 → 100 | 100 → 100 | 61 → 69 | 4.11 → 2.54 | 3.31 → 2.37 | 0 → 0 |
| /maya-shah/ | 92 → 95 | 100 → 100 | 100 → 100 | 61 → 69 | 2.89 → 2.45 | 2.41 → 2.38 | 0 → 0 |
| /book-appointment/ | 91 → 90 | 100 → 100 | 100 → 100 | 58 → 66 | 2.72 → 2.84 | 2.72 → 2.84 | 0 → 0 |

The five static photos went from 591,824 to 188,126 bytes in 900-pixel-wide WebP files. The hero and profile photos have high fetch priority. The roster loads eagerly on Doctors and lazily below the home hero. Sections with no doctor content skip the roster query. The site script uses its file modification time for cache invalidation. Page descriptions are escaped. The demo remains deliberately excluded from indexing. That limits SEO scores. Lighthouse accessibility checks do not replace manual testing.

Home and Doctors saw the largest LCP reductions. Booking has no large portrait to optimize. Its paint times increased by about 0.12 seconds in this pair of runs. The sample cannot distinguish server variability from a regression. Elementor's shared CSS and runtime still contribute unused code. Keeping the builder functional takes priority over stripping vendor assets.

To repeat, install Lighthouse locally with `npm install --prefix .local lighthouse@13.9.0`. Run the following for each path, changing the output filename. Avoid other requests to the single-process PHP server during measurements.

~~~powershell
.local\node_modules\.bin\lighthouse.cmd http://127.0.0.1:8088/ --chrome-flags="--headless=new" --only-categories=performance,accessibility,best-practices,seo --output=json --output-path=.local/home.json
~~~

For visual verification Chrome loaded all nine pages at 1440, 768 and 390 pixels, plus Home at 1024. Check card crops, heading hierarchy, header/footer, keyboard menu dismissal, native date input, slot selection and status messages. The tablet cards use three columns at 680–800 pixels to prevent overly wide portrait crops.

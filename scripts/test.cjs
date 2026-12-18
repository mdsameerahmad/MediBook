const { chromium } = require('../.local/node_modules/playwright-core');
const assert = require('node:assert/strict');
(async()=>{
 const browser=await chromium.launch({channel:'chrome'});
 try {
 const page=await browser.newPage({viewport:{width:1440,height:960},deviceScaleFactor:0.65});
 const errors=[];
 page.on('pageerror',e=>errors.push(e.message));
 page.on('console',m=>{if(m.type()==='error') errors.push(m.text())});
 page.on('response',r=>{if(r.status()>=400)errors.push(r.url())});
 const root='http://127.0.0.1:8088/';
 const pages=new Set([root]);
 for(const width of [1440,390,768,1024]){
 await page.setViewportSize({width,height:960});
 for(const url of pages){
 if(width===1024 && url!==root)continue;
 const r=await page.goto(url,{timeout:60000});
 assert.equal(r.status(),200);
 assert.equal(await page.locator('header.top,footer').count(),2);
 assert.equal(await page.locator('h1').count(),1);
 await page.evaluate(()=>window.scrollTo(0,document.body.scrollHeight));
 await page.waitForTimeout(250);
 await page.evaluate(()=>window.scrollTo(0,0));
 if(url===root)await page.screenshot({path:'.local/'+width+'.jpg'});
 const facts=await page.evaluate(()=>({
 heading:document.querySelector('h1')?.textContent,
 extra:document.documentElement.scrollWidth-innerWidth,
 widgets:document.querySelectorAll('.elementor-widget-shortcode').length,
 links:[...document.querySelectorAll('a')].map(a=>a.href.split(/[?#]/)[0])
 }));
 console.log(width,url,facts.heading,facts.extra,facts.widgets);
 if(!facts.heading||facts.extra>0||!facts.widgets)errors.push(url+' layout');
 facts.links.forEach(link=>{if(link.startsWith(root))pages.add(link)});
 if(width===390){
 await page.click('.toggle');
 assert(await page.isVisible('nav'));
 await page.keyboard.press('Escape');
 assert(!await page.isVisible('nav'));
 }
 if(url===root)await page.click('summary');
 }}
 console.log(errors);
 assert.equal(pages.size,9);
 assert.equal(errors.length,0);
 }finally{await browser.close()}
})();

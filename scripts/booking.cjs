// Creates one real demo reservation. Cancel it in Appointments after testing.
const {chromium}=require('../.local/node_modules/playwright-core');
const assert=require('node:assert/strict');
(async()=>{
 const browser=await chromium.launch({channel:'chrome'});
 try{
    const page=await browser.newPage({viewport:{width:390,height:850}});
    page.setDefaultTimeout(90000);
    const errors=[];
    page.on('pageerror',e=>errors.push(e.message));
    const root='http://127.0.0.1:8088/';
    await page.goto(root+'maya-shah/');
    await page.click('main .btn');
    assert.equal(await page.inputValue('[name=doctor]'),'maya-shah');
    const date=new Date(await page.getAttribute('[name=visit]','min'));
    date.setUTCDate(date.getUTCDate()+7-date.getUTCDay());
    await page.fill('[name=visit]',date.toISOString().slice(0,10));
    await page.click('.schedule button');
    await page.getByText(/No available times/).waitFor();
    date.setUTCDate(date.getUTCDate()+1);
    await page.fill('[name=visit]',date.toISOString().slice(0,10));
    await page.click('.schedule button');
    await page.waitForSelector('.reserve');
    assert(await page.evaluate(()=>document.documentElement.scrollWidth===innerWidth));
    const url=page.url();
    const slot=await page.locator('[name=slot]').first().inputValue();
    const mb_ticket=await page.inputValue('[name=mb_ticket]');
    await page.locator('[name=slot]').first().check();
    await page.click('.reserve button');
    await page.waitForSelector('.receipt');
    console.log(await page.innerText('.receipt'));
    const retry=await page.request.post(url,{form:{slot,mb_ticket}});
    assert.match(await retry.text(),/Booking unsuccessful/);
    await page.goto(url);
    assert.equal(await page.locator('[name=slot][value="'+slot+'"]').count(),0);
    assert.deepEqual(errors,[]);
    console.log('Closed day, confirmation, duplicate rejection and slot removal passed');
 }finally{await browser.close()}
})();

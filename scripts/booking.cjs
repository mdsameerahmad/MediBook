// Creates one real demo reservation. Cancel it in Appointments after testing.
const {chromium}=require('../.local/node_modules/playwright-core');
const assert=require('node:assert/strict');
(async()=>{
 const fs=require('node:fs');
 const inbox=()=>fs.readdirSync('.local/inbox').filter(f=>f.endsWith('.eml'));
 const before=inbox();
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
    for(const form of [{slot,mb_ticket:'invalid'},{slot:'25:00',mb_ticket},{slot:slot+'x',mb_ticket}]){
        const invalid=await page.request.post(url,{form});
        assert.match(await invalid.text(),/Booking unsuccessful/);
    }
    await page.locator('[name=slot]').first().check();
    await page.click('.reserve button');
    await page.waitForSelector('.receipt');
    const receipt=await page.innerText('.receipt');
    console.log(receipt);
    assert(await page.getByText('Confirmation saved to the local test inbox.').isVisible());
    const retry=await page.request.post(url,{form:{slot,mb_ticket}});
    assert.match(await retry.text(),/Booking unsuccessful/);
    await page.goto(url);
    assert.equal(await page.locator('[name=slot][value="'+slot+'"]').count(),0);
    assert.deepEqual(errors,[]);
    const files=inbox().filter(file=>!before.includes(file));
    assert.equal(files.length,1);
    const mail=fs.readFileSync('.local/inbox/'+files[0],'utf8');
    assert(mail.includes(receipt.match(/#\d+/)[0]));
    assert(mail.includes('visitor@medibook.example'));
    console.log('One local confirmation matched the booking');
    console.log('Closed day, confirmation, duplicate rejection and slot removal passed');
 }finally{await browser.close()}
})();

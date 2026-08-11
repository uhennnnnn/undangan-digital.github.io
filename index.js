const { Client } = require('whatsapp-web.js');
const express = require('express');
const bodyParser = require('body-parser');
const qrcode = require('qrcode-terminal');

const app = express();
app.use(bodyParser.json());

const client = new Client();

client.on('qr', qr => {
    console.log('Scan QR ini:');
    qrcode.generate(qr, { small: true });
});

client.on('ready', () => {
    console.log('WA BOT READY ✔');
});

client.initialize();

const delay = ms => new Promise(res => setTimeout(res, ms));

// 🔥 KIRIM BULK
app.post('/send-bulk', async (req, res) => {

    const data = req.body.data;

    if (!data || data.length === 0) {
        return res.json({ status: false, message: "Data kosong" });
    }

    let hasil = [];

    for (let i = 0; i < data.length; i++) {

        let item = data[i];

        try {
            await client.sendMessage(item.number + '@c.us', item.message);

            hasil.push({
                id: item.id,
                number: item.number,
                status: "sent"
            });

            console.log("Terkirim:", item.number);

            await delay(3000); // anti spam

        } catch (err) {
            hasil.push({
                id: item.id,
                number: item.number,
                status: "failed"
            });
        }
    }

    res.json({
        status: true,
        result: hasil
    });
});

app.listen(3000, () => {
    console.log("WA BLAST RUNNING http://localhost:3000");
});
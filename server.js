const express = require('express');
const mongoose = require('mongoose');
const bodyParser = require('body-parser');
const app = express();

// Connect to MongoDB
mongoose.connect('mongodb://localhost:27017/galleryCafe', { useNewUrlParser: true, useUnifiedTopology: true });

// Define a schema
const itemSchema = new mongoose.Schema({
    name: String,
    price: Number,
    img: String
});

// Create a model
const Item = mongoose.model('Item', itemSchema);

app.use(bodyParser.urlencoded({ extended: true }));

// Serve the admin form
app.get('/admin', (req, res) => {
    res.sendFile(__dirname + '/admin.html');
});

// Handle form submission
app.post('/add-item', (req, res) => {
    const newItem = new Item({
        name: req.body.name,
        price: req.body.price,
        img: req.body.img
    });

    newItem.save((err) => {
        if (err) {
            res.send('Error saving item.');
        } else {
            res.send('Item added successfully!');
        }
    });
});

app.listen(3000, () => {
    console.log('Server is running on port 3000');
});

app.get('/menu-items', (req, res) => {
    Item.find({}, (err, items) => {
        if (err) {
            res.send('Error fetching items.');
        } else {
            res.json(items);
        }
    });
});

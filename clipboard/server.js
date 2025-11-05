const express = require('express');
const multer = require('multer');
const mysql = require('mysql');
const session = require('express-session');
const path = require('path');
const exphbs = require('express-handlebars');
const { v4: uuidv4 } = require('uuid'); // Import uuidv4 function
const fs = require('fs'); // Import fs module for file operations

const app = express();
const port = 3000;

// Create Handlebars instance
const hbs = exphbs.create();

// Set Handlebars as the view engine
app.engine('handlebars', hbs.engine);
app.set('view engine', 'handlebars');

// Redirect root URL to 'home/' route
app.get('/', (req, res) => {
  res.redirect('/home');
});

// MySQL database connection configuration
const db = mysql.createConnection({
  host: 'localhost',
  user: 'root',
  password: '',
  database: 'proj_clipboard'
});

// Connect to MySQL database
db.connect((err) => {
  if (err) {
    throw err;
  }
  console.log('Connected to the MySQL database');
});

// Middleware for file upload
const upload = multer({ dest: 'uploads/' });

// Middleware for parsing JSON and URL-encoded form data
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// Middleware for session management
app.use(session({
  secret: '4b0bd59f635287a6d96ff58b712faebb56009eec983e284fcfb70f81e3a614598841ef160bc1051d9d46bbf00ba3a802d3267627699b36a81102c1d5cfec627d',
  resave: false,
  saveUninitialized: true
}));

// Serve static files from the 'public' directory
app.use(express.static(path.join(__dirname, 'public')));

// Middleware to check if the user is logged in
const isLoggedIn = (req, res, next) => {
  if (req.session.username) {
    // User is logged in, proceed to the next middleware
    next();
  } else {
    // User is not logged in, redirect to the login page
    res.redirect('/login');
  }
};

// Apply the isLoggedIn middleware to routes that require authentication
app.use(['/upload'], isLoggedIn);

// Set up your table schema before running this code
const tableName = 'files';


app.get('/upload_files', isLoggedIn, (req, res) => {
  res.sendFile(path.join(__dirname, 'public/file_upload.html'));
});


// POST endpoint for file upload
app.post('/upload', upload.single('file'), (req, res) => {
  const { title, description } = req.body;
  const { originalname } = req.file; // Get the original filename with extension
  const fileExtension = path.extname(originalname); // Get the file extension
  const newFilename = `${uuidv4()}${fileExtension}`; // Generate a new filename with UUID and original extension
  const username = req.session.username;

  // Move the uploaded file to a new location with the new filename
  fs.rename(req.file.path, path.join(__dirname, 'uploads', newFilename), (err) => {
    if (err) {
      console.log(err);
      res.status(500).json({ error: 'Failed to save file' });
      return;
    }

    // Insert data into MySQL table with the new filename
    const sql = `INSERT INTO ${tableName} (title, description, filename, username) VALUES (?, ?, ?, ?)`;
    db.query(sql, [title, description, newFilename, username], (err, result) => {
      if (err) {
        console.log(err);
        res.status(500).json({ error: 'Failed to upload file' });
      } else {
        res.status(200).json({ message: 'File uploaded successfully' });
      }
    });
  });
});





// Routes
app.get('/signup', (req, res) => {
  res.sendFile(path.join(__dirname, 'public/signup.html'));
});

app.post('/signup', (req, res) => {
  const { username, password } = req.body;
  // Check if the username already exists in the database
  const sql = 'SELECT * FROM tbl_users WHERE username = ?';
  db.query(sql, [username], (err, results) => {
    if (err) {
      throw err;
    }
    if (results.length > 0) {
      res.send('Username already exists');
    } else {
      // If username does not exist, insert new user into the database
      const insertSql = 'INSERT INTO tbl_users (username, password) VALUES (?, ?)';
      db.query(insertSql, [username, password], (err, result) => {
        if (err) {
          throw err;
        }
        res.send('Signup successful');
      });
    }
  });
});

app.get('/login', (req, res) => {
  // Store the original URL in session
  req.session.returnTo = req.query.returnTo || '/';
  res.sendFile(path.join(__dirname, 'public/login.html'));
});

app.post('/login', (req, res) => {
  const { username, password } = req.body;
  // Check if the username and password match a record in the database
  const sql = 'SELECT * FROM tbl_users WHERE username = ? AND password = ?';
  db.query(sql, [username, password], (err, results) => {
    if (err) {
      throw err;
    }
    if (results.length > 0) {
      // Set the username in session upon successful login
      req.session.username = username;
      // Redirect the user back to the original URL or home page if no original URL is stored
      res.redirect(req.session.returnTo || '/');
    } else {
      res.send('Invalid username or password');
    }
  });
});

// Route for logout
app.get('/logout', (req, res) => {
  // Destroy the session
  req.session.destroy((err) => {
    if (err) {
      console.log(err);
    } else {
      // Redirect the user to the login page after logout
      res.redirect('/login');
    }
  });
});

// Route to serve the dashboard HTML file
app.get('/uploaded_files', isLoggedIn, (req, res) => {
  res.sendFile(path.join(__dirname, 'public/uploaded_files.html'));
});

// Route to fetch the user's uploaded files
app.get('/files', isLoggedIn, (req, res) => {
  const username = req.session.username;
  const sql = 'SELECT title, description, filename FROM files WHERE username = ?';
  db.query(sql, [username], (err, results) => {
    if (err) {
      console.error('Error fetching files:', err);
      res.status(500).json({ error: 'Internal server error' });
    } else {
      res.json(results);
    }
  });
});

// Route to handle file downloads
app.get('/download/:filename', isLoggedIn, (req, res) => {
  const filename = req.params.filename;
  const filePath = path.join(__dirname, 'uploads', filename); // Assuming uploads directory is used
  res.download(filePath);
});

// Route to handle file deletion
app.delete('/delete/:filename', isLoggedIn, (req, res) => {
  const filename = req.params.filename;
  const filePath = path.join(__dirname, 'uploads', filename);

  // Delete the file from the server
  fs.unlink(filePath, (err) => {
    if (err) {
      console.error('Error deleting file:', err);
      res.status(500).json({ error: 'Failed to delete file' });
    } else {
      // Delete the file record from the database
      const sql = `DELETE FROM ${tableName} WHERE filename = ?`;
      db.query(sql, [filename], (err, result) => {
        if (err) {
          console.error('Error deleting file record from database:', err);
          res.status(500).json({ error: 'Failed to delete file record from database' });
        } else {
          res.status(200).json({ message: 'File deleted successfully' });
        }
      });
    }
  });
});



app.listen(port, () => {
  console.log(`Server is running on port ${port}`);
});

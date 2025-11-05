const crypto = require('crypto');

// Generate a random secret key
const generateSecretKey = () => {
  return crypto.randomBytes(64).toString('hex');
};

// Generate and print the secret key
console.log('Secret Key:', generateSecretKey());

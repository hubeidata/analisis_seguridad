const express = require('express');
const admin = require('firebase-admin');
const bodyParser = require('body-parser');
const cors = require('cors');
const app = express();
const port = 3001;

app.use(cors());
app.use(bodyParser.json());

const serviceAccount = require('./serviceAccountKey.json');

admin.initializeApp({
  credential: admin.credential.cert(serviceAccount),
});

app.post('/subscribe', async (req, res) => {
  const { token, topic } = req.body;

  if (!token || !topic) {
    return res.status(400).json({ message: 'Faltan token o topic' });
  }

  try {
    await admin.messaging().subscribeToTopic(token, topic);
    return res.json({ message: `Token suscrito al topic '${topic}'` });
  } catch (error) {
    console.error('Error suscribiendo al topic:', error);
    return res.status(500).json({ message: 'Error al suscribir al topic', error });
  }
});

app.listen(port, () => {
  console.log(`Servidor Node.js corriendo en http://localhost:${port}`);
});
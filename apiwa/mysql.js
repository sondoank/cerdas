const mysql = require('mysql2/promise');
const dbConfig = {
    host: 'localhost',
    user: 'apiwa', // replace with your MySQL username
    password: 'GtDY3WcyFGYSpN62', // replace with your MySQL password
    database: 'apiwa' // replace with your MySQL database name
};

// const dbConfig = {
//     host: 'localhost',
//     user: 'apiwa2', // replace with your MySQL username
//     password: 'wmAjRxMGaHy63kJA', // replace with your MySQL password
//     database: 'apiwa2' // replace with your MySQL database name
// };

// Create table if not exists
async function createTable() {
    const connection = await mysql.createConnection(dbConfig);
    await connection.execute(`CREATE TABLE IF NOT EXISTS sessions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        token VARCHAR(255) UNIQUE,
        phone VARCHAR(255),
        name VARCHAR(255),
        contacts TEXT,
        status VARCHAR(255),
        created_at DATETIME,
        updated_at DATETIME,
        auth TEXT
    )`);
    
    await connection.execute(`CREATE TABLE IF NOT EXISTS logs (
        id INT AUTO_INCREMENT PRIMARY KEY,
        token VARCHAR(255),
        phone VARCHAR(255),
        status VARCHAR(255),
        created_at DATETIME,
        updated_at DATETIME
    )`);
    
    await connection.end();
}

// InsertOrCreate sessions
async function InsertOrCreate(token, phone = null, name = null, contacts = null, status = null, auth = null) {
    const connection = await mysql.createConnection(dbConfig);
    const query = `INSERT INTO sessions (token, phone, name, contacts, status, created_at, updated_at, auth) 
                   VALUES (?, ?, ?, ?, ?, NOW(), NOW(), ?) 
                   ON DUPLICATE KEY UPDATE 
                   phone = VALUES(phone), 
                   name = VALUES(name), 
                   contacts = VALUES(contacts), 
                   status = VALUES(status), 
                   updated_at = NOW(), 
                   auth = VALUES(auth)`;
    
    await connection.execute(query, [token, phone, name, contacts, status, auth]);
    const result = await getDataByToken(token);
    await connection.end();
    return result;
}

// Get data by token
async function getDataByToken(token) {
    const connection = await mysql.createConnection(dbConfig);
    const [rows] = await connection.execute("SELECT * FROM sessions WHERE token = ?", [token]);
    await connection.end();
    return rows[0] || null;
}

// Get all sessions
async function getAllSessions(status = null) {
    const connection = await mysql.createConnection(dbConfig);
    let query = "SELECT * FROM sessions";
    const params = [];
    
    if (status) {
        query += " WHERE status = ?";
        params.push(status);
    }
    
    const [rows] = await connection.execute(query, params);
    await connection.end();
    return rows;
}

// Set session value
async function setSessionValue(token, col, value) {
    const connection = await mysql.createConnection(dbConfig);
    const query = `UPDATE sessions SET ${col} = ?, updated_at = NOW() WHERE token = ?`;
    await connection.execute(query, [value, token]);
    const result = await getDataByToken(token);
    await connection.end();
    return result;
}

// Delete session by token
async function deleteSession(token) {
    const connection = await mysql.createConnection(dbConfig);
    const query = "DELETE FROM sessions WHERE token = ?";
    await connection.execute(query, [token]);
    await connection.end();
    return true;
}

// Insert log
async function insertLog(token, phone, status) {
    const connection = await mysql.createConnection(dbConfig);
    const query = "INSERT INTO logs (token, phone, status, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())";
    await connection.execute(query, [token, phone, status]);
    await connection.end();
    return true;
}

// Delete logs older than 30 days
async function deleteLogs() {
    const connection = await mysql.createConnection(dbConfig);
    const query = "DELETE FROM logs WHERE created_at < NOW() - INTERVAL 30 DAY";
    await connection.execute(query);
    await connection.end();
    return true;
}

module.exports = {
    createTable,
    InsertOrCreate,
    getDataByToken,
    getAllSessions,
    setSessionValue,
    deleteSession,
    insertLog,
    deleteLogs
};
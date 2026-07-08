const sqlite3 = require('sqlite3').verbose();
const dbpath = './db.sqlite';
// const db = new sqlite3.Database('./db.sqlite');

// create table if not exists sessions (id INTEGER PRIMARY KEY AUTOINCREMENT, token TEXT, phone TEXT, name TEXT, contacts TEXT, status TEXT, created_at TEXT, updated_at TEXT,auth TEXT);

async function createTable() {
    const db = new sqlite3.Database(dbpath);
    db.serialize(() => {
        db.run(`CREATE TABLE IF NOT EXISTS sessions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            token TEXT UNIQUE,
            phone TEXT,
            name TEXT,
            contacts TEXT,
            status TEXT,
            created_at TEXT,
            updated_at TEXT,
            auth TEXT
        )`);
        // loger create table
        db.run(`CREATE TABLE IF NOT EXISTS logs (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            token TEXT,
            phone TEXT,
            status TEXT,
            created_at TEXT,
            updated_at TEXT
        )`);
    });
    db.close();
}

// InsertOrCreate sessions jika token tidak ada maka insert jika ada maka update
async function InsertOrCreate(token, phone = null, name = null, contacts = null, status = null, auth = null) {
    const db = new sqlite3.Database(dbpath);
    const query = "INSERT OR REPLACE INTO sessions (token, phone, name, contacts, status, created_at, updated_at, auth) VALUES (?,?,?,?,?,?,?,?)";
    const stmt = db.prepare(query);
    stmt.run(token, phone, name, contacts, status, new Date(), new Date(), auth);
    stmt.finalize();
    db.close();
    return await getDataByToken(token);
}

// get data token by token
async function getDataByToken(token) {
    const db = new sqlite3.Database(dbpath);
    const query = "SELECT * FROM sessions WHERE token = ?";
    const stmt = db.prepare(query);
    let result = null;
    stmt.get(token, (err, row) => {
        if (err) {
            console.log(err);
        } else {
            // console.log(row);
            result = row;
        }
    }
    );
    stmt.finalize();
    db.close();
    return result;
}

// get all data sessions optional status jika ada status maka filter berdasarkan status
async function getAllSessions(status = null) {
    const db = new sqlite3.Database(dbpath);
    let query = "SELECT * FROM sessions";
    if (status) {
        query += " WHERE status = ?";
    }
    const stmt = db.prepare(query);
    let result = await new Promise((resolve, reject) => {
        stmt.all(status ? [status] : [], (err, rows) => {
            if (err) {
                reject(err);
            } else {
                resolve(rows);
            }
        }
        );
    });
    stmt.finalize();
    db.close();
    return result;
}

// set session col by token
async function setSessionValue(token, col, value) {
    const db = new sqlite3.Database(dbpath);
    const query = `UPDATE sessions SET ${col} = ? WHERE token = ?`;
    const stmt = db.prepare(query);
    stmt.run(value, token);
    stmt.finalize();
    db.close();
    return await getDataByToken(token);
}

// delete session by token
async function deleteSession(token) {
    const db = new sqlite3.Database(dbpath);
    const query = "DELETE FROM sessions WHERE token = ?";
    const stmt = db.prepare(query);
    stmt.run(token);
    stmt.finalize();
    db.close();
    return true;
}

// insertLog
async function insertLog(...data) {
    const db = new sqlite3.Database(dbpath);
    const query = "INSERT INTO logs (token, phone, status, created_at, updated_at) VALUES (?,?,?,?,?)";
    const stmt = db.prepare(query);
    let created_at = new Date().toISOString();
    let updated_at = new Date().toISOString();
    stmt.run(...data, created_at, updated_at);
    stmt.finalize();
    db.close();
    return true;
}

// delete logs data lebih dari 30 hari dari created_at
async function deleteLogs() {
    const db = new sqlite3.Database(dbpath);
    const query = "DELETE FROM logs WHERE created_at < ?";
    const stmt = db.prepare(query);
    let created_at = new Date();
    created_at.setDate(created_at.getDate() - 30);
    stmt.run(created_at.toISOString());
    stmt.finalize();
    db.close();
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

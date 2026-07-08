import { parse } from '@vue/compiler-dom'
import fs from 'fs'

const content = fs.readFileSync('Modules/Attendance/Pages/Absensi.vue', 'utf-8')
try {
    parse(content)
    console.log("Parse successful!")
} catch (e) {
    console.log("Error:", e.message)
    if (e.loc) {
        console.log("Location:", e.loc)
    }
}

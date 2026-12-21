<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop #HTML - FORM</title>
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Anuphan:wght@400;500;700&display=swap");

        /* ชุดสี */
        :root {
            color-scheme: light;
            --bg: #e8ede9;
            --card: #ffffff;
            --field: #f7f9f7;
            --text: #26302c;
            --line: #dae1dc;
            --main: #4f6b5f;
        }
        @media (prefers-color-scheme: dark) {
            :root {
                color-scheme: dark;
                --bg: #161a18;
                --card: #1f2421;
                --field: #272e2a;
                --text: #eef2ef;
                --line: #414c46;
                --main: #a8c8b8;
            }
        }

        * { box-sizing: border-box; }

        /* จัดการ์ดให้อยู่กลางหน้าจอ */
        body {
            margin: 0;
            min-height: 100vh;
            padding: 16px;
            display: flex;
            justify-content: center;   /* กลางแนวนอน */
            align-items: center;       /* กลางแนวตั้ง */
            background: var(--bg);
            color: var(--text);
            font-family: "Anuphan", sans-serif;
        }

        .card {
            width: 100%;
            max-width: 720px;
            background: var(--card);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(30, 45, 38, 0.12);
        }

        header {
            padding: 18px;
            text-align: center;
            color: #ffffff;
            background: #4f6b5f;
        }
        h1 { margin: 0; font-size: 1.6rem; }
        header p { margin: 4px 0 0; }

        /* ฟอร์ม 2 คอลัมน์ */
        form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px 20px;
            padding: 22px 28px;
        }
        .field { min-width: 0; }
        .full { grid-column: 1 / -1; }
        .title { display: block; margin-bottom: 6px; font-weight: 700; }

        /* ช่องกรอก */
        input, textarea { font: inherit; accent-color: var(--main); }

        input[type="text"], input[type="date"], input[type="number"],
        input[type="file"], input[type="color"], textarea {
            width: 100%;
            height: 44px;
            padding: 8px 12px;
            color: var(--text);
            background: var(--field);
            border: 1px solid var(--line);
            border-radius: 10px;
        }
        textarea { height: 72px; resize: vertical; }
        input[type="file"] { padding: 6px; }
        input[type="color"] { padding: 4px; cursor: pointer; }

        input::file-selector-button {
            margin-right: 10px;
            padding: 4px 12px;
            font: inherit;
            color: #ffffff;
            background: #4f6b5f;
            border: 0;
            border-radius: 8px;
            cursor: pointer;
        }

        input:focus-visible, textarea:focus-visible {
            outline: 3px solid var(--main);
            outline-offset: 1px;
        }

        /* ปุ่มตัวเลือก */
        .options { display: flex; flex-wrap: wrap; gap: 8px; }
        .options label {
            display: flex;
            align-items: center;
            gap: 6px;
            height: 44px;
            padding: 0 12px;
            background: var(--field);
            border: 1px solid var(--line);
            border-radius: 10px;
            cursor: pointer;
        }
        .options label:has(input:checked) {
            border-color: var(--main);
            box-shadow: inset 0 0 0 1px var(--main);
        }

        .consent { display: flex; justify-content: center; align-items: center; gap: 8px; }

        /* ปุ่ม Reset / Submit */
        .actions { display: flex; justify-content: center; gap: 12px; }
        .actions input {
            min-width: 140px;
            height: 46px;
            font-weight: 700;
            border-radius: 999px;
            cursor: pointer;
        }
        input[type="submit"] {
            border: 0;
            color: #ffffff;
            background: #4f6b5f;
        }
        input[type="reset"] {
            border: 2px solid var(--main);
            color: var(--main);
            background: transparent;
        }
        .actions input:hover { filter: brightness(1.12); }

        /* จอมือถือ: เหลือคอลัมน์เดียว */
        @media (max-width: 600px) {
            form { grid-template-columns: 1fr; padding: 20px; }
        }
    </style>
</head>
<body>
    <main class="card">
        <header>
            <h1>Workshop #HTML - FORM</h1>
            <p>กรอกข้อมูลของคุณ ช่องที่มี * จำเป็นต้องกรอก</p>
        </header>

        <form action="#" method="get">
            <div class="field">
                <label class="title" for="fname">ชื่อ *</label>
                <input type="text" id="fname" name="fname" placeholder="เช่น สมชาย" required>
            </div>
            <div class="field">
                <label class="title" for="lname">นามสกุล *</label>
                <input type="text" id="lname" name="lname" placeholder="เช่น ใจดี" required>
            </div>

            <div class="field">
                <label class="title" for="birthdate">วัน/เดือน/ปีเกิด</label>
                <input type="date" id="birthdate" name="birthdate">
            </div>
            <div class="field">
                <label class="title" for="age">อายุ</label>
                <input type="number" id="age" name="age" min="0" max="120">
            </div>

            <div class="field">
                <span class="title">เพศ</span>
                <div class="options">
                    <label><input type="radio" name="gender" value="male"> ชาย</label>
                    <label><input type="radio" name="gender" value="female"> หญิง</label>
                </div>
            </div>
            <div class="field">
                <label class="title" for="photo">รูป</label>
                <input type="file" id="photo" name="photo" accept="image/*">
            </div>

            <div class="field full">
                <label class="title" for="address">ที่อยู่</label>
                <textarea id="address" name="address"></textarea>
            </div>

            <div class="field">
                <label class="title" for="color">สีที่ชอบ</label>
                <input type="color" id="color" name="color" value="#ff0000">
            </div>
            <div class="field">
                <span class="title">แนวเพลงที่ชอบ</span>
                <div class="options">
                    <label><input type="radio" name="music" value="life"> เพื่อชีวิต</label>
                    <label><input type="radio" name="music" value="country"> ลูกทุ่ง</label>
                    <label><input type="radio" name="music" value="other"> อื่นๆ</label>
                </div>
            </div>

            <label class="consent full">
                <input type="checkbox" name="consent" required> ยินยอมให้เก็บข้อมูล *
            </label>

            <div class="actions full">
                <input type="reset" value="Reset">
                <input type="submit" value="Submit">
            </div>
        </form>
    </main>
</body>
</html>

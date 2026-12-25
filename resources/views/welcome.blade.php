<!DOCTYPE html>
<html>

<head>

    <title>Workshop #HTML - FORM</title>
    <link rel="stylesheet" href="{{ asset('assets/mystyle.css') }}" />
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ตั้งค่าพื้นฐาน */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* พื้นหลัง */
        body {
            font-family: 'Kanit', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #123d2b, #205c3b);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
            color: #333;
        }

        /* กล่องฟอร์ม */
        .container {
            width: 620px;
            background: #ffffff;
            padding: 35px 40px;
            border-radius: 15px;
            border-top: 7px solid #b22222;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }

        /* หัวข้อ */
        h1 {
            text-align: center;
            color: #b22222;
            font-size: 30px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        /* เส้นตกแต่ง */
        .line {
            width: 80px;
            height: 4px;
            background: #c9a227;
            margin: 12px auto 25px;
            border-radius: 5px;
        }

        /* ตาราง */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 13px;
        }

        td {
            padding: 4px;
            vertical-align: middle;
            color: #234b35;
        }

        td:first-child {
            width: 35%;
            font-weight: 500;
        }

        /* ช่องกรอกข้อมูล */
        input[type="text"],
        input[type="number"],
        input[type="date"],
        input[type="file"],
        textarea,
        select {
            width: 100%;
            padding: 11px;
            border: 1px solid #d5ded7;
            border-radius: 7px;
            font-family: 'Kanit', sans-serif;
            font-size: 14px;
            outline: none;
            background: #fafafa;
            transition: 0.3s;
        }

        /* เอฟเฟกต์ช่องกรอก */
        input:focus,
        textarea:focus,
        select:focus {
            border-color: #b22222;
            background: #fff;
            box-shadow: 0 0 5px rgba(178, 34, 34, 0.15);
        }

        textarea {
            resize: vertical;
        }

        /* Radio และ Checkbox */
        input[type="radio"],
        input[type="checkbox"] {
            accent-color: #b22222;
            cursor: pointer;
        }

        label {
            cursor: pointer;
        }

        /* ส่วนยินยอม */
        .consent {
            background: #edf5ee;
            padding: 13px;
            border-radius: 7px;
            text-align: center;
            color: #205c3b;
        }

        /* ปุ่ม */
        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 10px;
        }

        input[type="reset"],
        input[type="submit"] {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 7px;
            font-family: 'Kanit', sans-serif;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
        }

        /* ปุ่มล้างข้อมูล */
        input[type="reset"] {
            background: #205c3b;
            color: white;
        }

        /* ปุ่มส่งข้อมูล */
        input[type="submit"] {
            background: #b22222;
            color: white;
        }

        /* Hover ปุ่ม */
        input[type="reset"]:hover {
            background: #16452c;
        }

        input[type="submit"]:hover {
            background: #8d1717;
        }

        /* ข้อความท้าย */
        .footer {
            text-align: center;
            color: #b22222;
            margin-top: 22px;
            font-size: 16px;
            font-weight: 500;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Workshop #HTML - FORM</h1>

        <div class="line"></div>

        <form action="#" method="post" enctype="multipart/form-data">

            <table>

                <tr>
                    <td><label for="fname">ชื่อ</label></td>
                    <td><input type="text" id="fname" name="fname"></td>
                </tr>

                <tr>
                    <td><label for="lname">สกุล</label></td>
                    <td><input type="text" id="lname" name="lname"></td>
                </tr>

                <tr>
                    <td><label for="dob">วัน/เดือน/ปีเกิด</label></td>
                    <td><input type="date" id="dob" name="dob"></td>
                </tr>

                <tr>
                    <td><label for="age">อายุ</label></td>
                    <td><input type="number" id="age" name="age"></td>
                </tr>

                <tr>
                    <td>เพศ</td>
                    <td>
                        <input type="radio" id="male" name="gender" value="ชาย">
                        <label for="male">ชาย</label>

                        <input type="radio" id="female" name="gender" value="หญิง">
                        <label for="female">หญิง</label>
                    </td>
                </tr>

                <tr>
                    <td><label for="photo">รูป</label></td>
                    <td><input type="file" id="photo" name="photo"></td>
                </tr>

                <tr>
                    <td><label for="address">ที่อยู่</label></td>
                    <td>
                        <textarea id="address" name="address" rows="5" cols="22"></textarea>
                    </td>
                </tr>

                <tr>
                    <td><label for="color">สีที่ชอบ</label></td>
                    <td>
                        <select id="color" name="color">
                            <option value="สีแดง">สีแดง</option>
                            <option value="สีดำ">สีดำ</option>
                            <option value="สีขาว">สีขาว</option>
                            <option value="สีน้ำเงิน">สีน้ำเงิน</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <td>แนวเพลงที่ชอบ</td>
                    <td>
                        <input type="radio" id="phueachivit" name="fav_music" value="เพื่อชีวิต">
                        <label for="phueachivit">เพื่อชีวิต</label>

                        <input type="radio" id="lukthung" name="fav_music" value="ลูกทุ่ง">
                        <label for="lukthung">ลูกทุ่ง</label>

                        <input type="radio" id="other" name="fav_music" value="อื่นๆ">
                        <label for="other">อื่นๆ</label>
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <div class="consent">
                            <input type="checkbox" id="consent" name="consent" value="yes">
                            <label for="consent">ยินยอมให้เก็บข้อมูล</label>
                        </div>
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <div class="buttons">
                            <input type="reset" value="ล้างข้อมูล">
                            <input type="submit" value="ส่งข้อมูล">
                        </div>
                    </td>
                </tr>

            </table>

        </form>

        <div class="footer">
            Merry Christmas & Happy New Year
        </div>

    </div>

</body>

</html>

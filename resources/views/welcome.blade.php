<!DOCTYPE html>
<html>

<head>

    <title>Workshop #HTML - FORM</title>
    <link rel="stylesheet" href="{{ asset('assets/mystyle.css') }}" />
</head>

<body>

    <h1>Workshop #HTML - FORM</h1>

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
                <td><input type="text" id="age" name="age"></td>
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
                    <br>
                    <input type="checkbox" id="consent" name="consent" value="yes">
                    <label for="consent">ยินยอมให้เก็บข้อมูล</label>
                    <br><br>
                </td>
            </tr>
            <tr>
                <td><input type="reset"> </td>
                <td><input type="submit"></td>

            </tr>
        </table>
    </form>
</body>

</html>

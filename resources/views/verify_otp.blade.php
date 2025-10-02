<div>
   <form action="{{route('otp.verify')}}" method="POST">
    @csrf
    <input type="hidden" name="phone" value="{{ session('phone_number') }}">
    <label for="verify_otp">Please Enter the OTP</label>
    <input type="text" require name="otp">
    <button>verify</button>
   </form>
   <p>OTP has been sent to this number: {{session('phone_number')}}</p>
</div>
<button onclick="goBack()">Back</button>
    <script>
        function goBack(){
            window.history.back();
        }
    </script>


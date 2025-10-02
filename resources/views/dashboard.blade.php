    <div>
        @if(session('message'))
        <div class="alert alert-success">
            {{session('message')}}   
        </div>
        @endif
        <form action="{{route('otp.send')}}" method="POST">
            @csrf
            <label for="phone">Enter Your phone number</label>
            <input type="text" name="phone" require>
            <button>submit</button>
        </form>
    </div>

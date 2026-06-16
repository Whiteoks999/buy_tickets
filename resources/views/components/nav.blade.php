<div>
<nav class="navbar">
        <div class="navbar-left">
            <div class="logo">
                <a href="{{url('indexs')}}"  class="logo">
                    <img src="img/logo.jpg" alt="" class="logo-img">
                <span>Tibus</span>
                </a>
            </div>
        </div>
        <div class="navbar-right">
            <a href="{{url('profiles')}}" class="navbar-link">Билеты</a>
            <div class="profile">
                <img src="img/ava.jpg" alt="Профиль" class="profile-img">
                <span class="profile-name">{{$user->name}}</span>
            </div>
        </div>
    </nav>
</div>
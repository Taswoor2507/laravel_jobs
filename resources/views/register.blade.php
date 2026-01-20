<div>
    <h1>Register page</h1>
    <form action="/register" method="POST">
        @csrf
        <input type="text"  name="name" placeholder="Enter you name"  required />
        <br><br>
        <input type="email"  name="email" placeholder="Enter you email"  required/>
        <br><br>
        <input type="password"  name="password" placeholder="Enter you password" required />
        <br><br>
        <button type="submit">Register</button>
    </form>    
</div>

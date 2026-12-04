 <!-- Header & Navigasi -->
 <header>
     <nav class="navbar">
         <div class="logo">Aulia's Blossom Nails</div>
         <ul class="nav-links">
             <li><a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a></li>
             <li><a href="/gallery" class="{{ request()->is('gallery') ? 'active' : '' }}">Gallery</a></li>
             <li><a href="/pricelist" class="{{ request()->is('pricelist') ? 'active' : '' }}">Pricelist</a></li>
             <li><a href="/booking" class="{{ request()->is('booking') ? 'active' : '' }}">Booking</a></li>
             <li><a href="/location" class="{{ request()->is('location') ? 'active' : '' }}">Location</a></li>
         </ul>
     </nav>
 </header>

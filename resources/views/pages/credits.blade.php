@extends('layouts.app')

@section('title', 'Image Credits')

@section('content')
@include('partials.page-hero', ['title' => 'Image Credits', 'subtitle' => 'Sources and licences of the photographs used on this site.'])
<section class="section">
  <div class="container">
    <p class="lead">Slider photographs of Rabat come from Wikimedia Commons and are used under their free licences. Check each file's page for the exact licence and author before publishing.</p>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Image</th><th>Source file</th><th>Author &amp; licence</th></tr></thead>
        <tbody>
          <tr><td>Hassan Tower</td><td><a href="https://commons.wikimedia.org/wiki/File:Hassan_Tower.jpg">File:Hassan_Tower.jpg</a></td><td>See file page</td></tr>
          <tr><td>Kasbah of the Udayas</td><td><a href="https://commons.wikimedia.org/wiki/File:Kasbah_des_Oudaias_P1060356.JPG">File:Kasbah_des_Oudaias_P1060356.JPG</a></td><td>Pline · CC BY-SA 3.0 / GFDL</td></tr>
          <tr><td>Mausoleum of Mohammed V</td><td><a href="https://commons.wikimedia.org/wiki/File:Mausoleum_of_Mohammed_V_Rabat_Morocco.jpg">File:Mausoleum_of_Mohammed_V_Rabat_Morocco.jpg</a></td><td>See file page</td></tr>
          <tr><td>Bou Regreg river</td><td><a href="https://commons.wikimedia.org/wiki/File:BouRegreg.jpg">File:BouRegreg.jpg</a></td><td>See file page</td></tr>
          <tr><td>Bab Oudaya</td><td><a href="https://commons.wikimedia.org/wiki/File:Bab_Oudaia2.jpg">File:Bab_Oudaia2.jpg</a></td><td>See file page</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>
@endsection

<%-- Head of the landing and login pages: favicons and the app's stylesheets
     (FriendlyProduct.stylesheets, from the app's Vite build). --%>
<% base_tag %>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<% include Atwx\Friendly\Includes\FriendlyIcons %>
$ViteClient.RAW
<% loop $FriendlyProduct.Stylesheets %>
<link rel="stylesheet" href="$Vite($Path)">
<% end_loop %>

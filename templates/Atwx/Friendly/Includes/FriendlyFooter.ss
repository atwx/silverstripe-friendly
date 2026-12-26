<% with $FriendlyProduct %>
<footer class="fl-footer">
    <p class="fl-footer__credit">$Credit<% if $CreditLink %> – <a href="$CreditLink.URL.ATT">$CreditLink.Title</a><% end_if %></p>
    <% if $FooterLinks %>
    <nav class="fl-footer__links" aria-label="<%t Atwx\Friendly\FriendlyProduct.LEGAL 'Legal' %>">
        <% loop $FooterLinks %><a href="$URL.ATT">$Title</a><% end_loop %>
    </nav>
    <% end_if %>
</footer>
<% end_with %>

<!-- JooDatabase: initial template for new databases  -->
<table class="contentpaneopen" width="100%">
	<tr>
	<!-- Select titles by first char -->
		<td align="center" valign="top">{joodb alphabox}</td>
	</tr>
	<tr>
	<!-- Search box -->
		<td align="center" valign="top">{joodb searchbox}</td>
	</tr>
	<tr>
		<td>
			<!-- Remember {joodb FIELDNAME} is replaced by field content  -->			
			<table width="100%">
				<tr>
					#C_DEFAULT_HEADER
				</tr>
				<!-- Loop here... dont remove the two joodb loop declarations -->
				<!-- You can limit the length of field by adding a |111 to field wildcard e.g. {joodb longtext|150} -->
				{joodb loop}
					#C_DEFAULT_LOOP
				{joodb loop}
				<tr>
					<td align="center"><br><h3>{joodb nodata}</h3></td>
				</tr>
			</table>
		</td>
	</tr>
	<tr>
	<!-- Page Navigation -->
		<td align="center" valign="top">{joodb pagenav}<br/>{joodb pagecount}{joodb limitbox}</td>
	</tr>
</table>

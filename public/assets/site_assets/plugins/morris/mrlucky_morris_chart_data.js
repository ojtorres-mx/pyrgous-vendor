jQuery(document).ready(function() {
    'use strict';
    new Morris.Donut({
        element: "morris_chart_4",
        
		data: 
		[
			{
				label: "Chedraui",
				value: 57
			}, 
			
			{
				label: "City Market",
				value: 38
			}, 
			
			{
				label: "Fresco",
				value: 16
			}, 
			
			{
				label: "La Comer",
				value: 27
			},
			
			{
				label: "Mega",
				value: 57
			}, 
			
			{
				label: "Superama",
				value: 38
			}, 
			
			{
				label: "Soriana",
				value: 16
			}, 
			
			{
				label: "Walmart",
				value: 27
			}
			
			
		],
		
        colors: ["#28a745", "#6c757d", "#4BB2C5", "#559BD7", "#fd7e14", "#dc3545", "#6610f2", "#20c997"]
    })
});
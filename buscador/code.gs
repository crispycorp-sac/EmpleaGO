{\rtf1\ansi\ansicpg1252\cocoartf2580
\cocoatextscaling0\cocoaplatform0{\fonttbl\f0\fnil\fcharset0 Menlo-Regular;}
{\colortbl;\red255\green255\blue255;\red77\green80\blue85;\red246\green247\blue249;\red46\green49\blue51;
\red20\green67\blue174;\red24\green25\blue27;\red186\green6\blue115;\red162\green0\blue16;\red18\green115\blue126;
}
{\*\expandedcolortbl;;\cssrgb\c37255\c38824\c40784;\cssrgb\c97255\c97647\c98039;\cssrgb\c23529\c25098\c26275;
\cssrgb\c9412\c35294\c73725;\cssrgb\c12549\c12941\c14118;\cssrgb\c78824\c15294\c52549;\cssrgb\c70196\c7843\c7059;\cssrgb\c3529\c52157\c56863;
}
\margl1440\margr1440\vieww11520\viewh8400\viewkind0
\deftab720
\pard\pardeftab720\sl400\partightenfactor0

\f0\fs26 \cf2 \cb3 \expnd0\expndtw0\kerning0
\outl0\strokewidth0 \strokec2 // Function to create a simple form and handle form submissions\cf4 \cb1 \strokec4 \
\pard\pardeftab720\sl400\partightenfactor0
\cf5 \cb3 \strokec5 function\cf4 \strokec4  \cf6 \strokec6 doGet\cf4 \strokec4 () \{\cb1 \
\pard\pardeftab720\sl400\partightenfactor0
\cf4 \cb3   \cf5 \strokec5 var\cf4 \strokec4  \cf6 \strokec6 htmlOutput\cf4 \strokec4  = \cf7 \strokec7 HtmlService\cf4 \strokec4 .\cf6 \strokec6 createHtmlOutputFromFile\cf4 \strokec4 (\cf8 \strokec8 'Page'\cf4 \strokec4 ).\cf6 \strokec6 setXFrameOptionsMode\cf4 \strokec4 (\cf7 \strokec7 HtmlService\cf4 \strokec4 .\cf7 \strokec7 XFrameOptionsMode\cf4 \strokec4 .\cf7 \strokec7 ALLOWALL\cf4 \strokec4 )\cb1 \
\cb3       .\cf6 \strokec6 setTitle\cf4 \strokec4 (\cf8 \strokec8 'Data Input Form'\cf4 \strokec4 )\cb1 \
\cb3       .\cf6 \strokec6 setSandboxMode\cf4 \strokec4 (\cf7 \strokec7 HtmlService\cf4 \strokec4 .\cf7 \strokec7 SandboxMode\cf4 \strokec4 .\cf7 \strokec7 IFRAME\cf4 \strokec4 );\cb1 \
\cb3   \cf5 \strokec5 return\cf4 \strokec4  \cf6 \strokec6 htmlOutput\cf4 \strokec4 ;\cb1 \
\cb3 \}\cb1 \
\
\pard\pardeftab720\sl400\partightenfactor0
\cf2 \cb3 \strokec2 // Function to handle form submissions and update cells\cf4 \cb1 \strokec4 \
\pard\pardeftab720\sl400\partightenfactor0
\cf5 \cb3 \strokec5 function\cf4 \strokec4  \cf6 \strokec6 updateCells\cf4 \strokec4 (\cb1 \
\pard\pardeftab720\sl400\partightenfactor0
\cf4 \cb3   \cf6 \strokec6 genero\cf4 \strokec4 ,\cb1 \
\cb3   \cf6 \strokec6 edadMinima\cf4 \strokec4 ,\cb1 \
\cb3   \cf6 \strokec6 edadMaxima\cf4 \strokec4 ,\cb1 \
\cb3   \cf6 \strokec6 frecuenciaEmpleo\cf4 \strokec4 ,\cb1 \
\cb3   \cf6 \strokec6 estudios\cf4 \strokec4 ,\cb1 \
\cb3   \cf6 \strokec6 puestoTrabajo\cf4 \strokec4 ,\cb1 \
\cb3   \cf6 \strokec6 especialidad\cf4 \strokec4 ,\cb1 \
\cb3   \cf6 \strokec6 tiempoExperiencia\cf4 \strokec4 ,\cb1 \
\cb3   \cf6 \strokec6 distritoResidencia\cf4 \strokec4 ,\cb1 \
\cb3   \cf6 \strokec6 nivelIngles\cf4 \strokec4 ,\cb1 \
\cb3   \cf6 \strokec6 nivelExcel\cf4 \strokec4 ,\cb1 \
\cb3   \cf6 \strokec6 expectativaSalarial\cf4 \cb1 \strokec4 \
\cb3 ) \{\cb1 \
\cb3   \cf2 \strokec2 // Specify the spreadsheet ID and sheet name\cf4 \cb1 \strokec4 \
\cb3   \cf5 \strokec5 var\cf4 \strokec4  \cf6 \strokec6 spreadsheetId\cf4 \strokec4  = \cf8 \strokec8 "1Ul8WHirlGTA9MKsxWS-7KgSOkFflJBuL7eyeOrQ3Gy8"\cf4 \strokec4 ;\cb1 \
\cb3   \cf5 \strokec5 var\cf4 \strokec4  \cf6 \strokec6 sheetName\cf4 \strokec4  = \cf8 \strokec8 "Param. Matching"\cf4 \strokec4 ;\cb1 \
\
\cb3   \cf2 \strokec2 // Open the specified spreadsheet and sheet\cf4 \cb1 \strokec4 \
\cb3   \cf5 \strokec5 var\cf4 \strokec4  \cf6 \strokec6 spreadsheet\cf4 \strokec4  = \cf7 \strokec7 SpreadsheetApp\cf4 \strokec4 .\cf6 \strokec6 openById\cf4 \strokec4 (\cf6 \strokec6 spreadsheetId\cf4 \strokec4 );\cb1 \
\cb3   \cf5 \strokec5 var\cf4 \strokec4  \cf6 \strokec6 sheet\cf4 \strokec4  = \cf6 \strokec6 spreadsheet\cf4 \strokec4 .\cf6 \strokec6 getSheetByName\cf4 \strokec4 (\cf6 \strokec6 sheetName\cf4 \strokec4 );\cb1 \
\
\cb3   \cf2 \strokec2 // Prepare the data array\cf4 \cb1 \strokec4 \
\cb3   \cf5 \strokec5 var\cf4 \strokec4  \cf6 \strokec6 data\cf4 \strokec4  = [\cb1 \
\cb3     [\cf6 \strokec6 genero\cf4 \strokec4 ],\cb1 \
\cb3     [\cf6 \strokec6 edadMinima\cf4 \strokec4 ],\cb1 \
\cb3     [\cf6 \strokec6 edadMaxima\cf4 \strokec4 ],\cb1 \
\cb3     [\cf6 \strokec6 frecuenciaEmpleo\cf4 \strokec4 ],\cb1 \
\cb3     [\cf6 \strokec6 estudios\cf4 \strokec4 ],\cb1 \
\cb3     [\cf6 \strokec6 puestoTrabajo\cf4 \strokec4 ],\cb1 \
\cb3     [\cf6 \strokec6 especialidad\cf4 \strokec4 ],\cb1 \
\cb3     [\cf6 \strokec6 tiempoExperiencia\cf4 \strokec4 ],\cb1 \
\cb3     [\cf6 \strokec6 distritoResidencia\cf4 \strokec4 ],\cb1 \
\cb3     [\cf6 \strokec6 nivelIngles\cf4 \strokec4 ],\cb1 \
\cb3     [\cf6 \strokec6 nivelExcel\cf4 \strokec4 ],\cb1 \
\cb3     [\cf6 \strokec6 expectativaSalarial\cf4 \strokec4 ]\cb1 \
\cb3   ];\cb1 \
\
\cb3   \cf2 \strokec2 // Define the target cell range for each input field\cf4 \cb1 \strokec4 \
\cb3   \cf5 \strokec5 var\cf4 \strokec4  \cf6 \strokec6 targetCellRanges\cf4 \strokec4  = [\cb1 \
\cb3     \cf8 \strokec8 'B3'\cf4 \strokec4 , \cf2 \strokec2 // genero\cf4 \cb1 \strokec4 \
\cb3     \cf8 \strokec8 'B4'\cf4 \strokec4 , \cf2 \strokec2 // edadMinima\cf4 \cb1 \strokec4 \
\cb3     \cf8 \strokec8 'B5'\cf4 \strokec4 , \cf2 \strokec2 // edadMaxima\cf4 \cb1 \strokec4 \
\cb3     \cf8 \strokec8 'B6'\cf4 \strokec4 , \cf2 \strokec2 // frecuenciaEmpleo\cf4 \cb1 \strokec4 \
\cb3     \cf8 \strokec8 'B7'\cf4 \strokec4 , \cf2 \strokec2 // estudios\cf4 \cb1 \strokec4 \
\cb3     \cf8 \strokec8 'B8'\cf4 \strokec4 , \cf2 \strokec2 // puestoTrabajo\cf4 \cb1 \strokec4 \
\cb3     \cf8 \strokec8 'B9'\cf4 \strokec4 , \cf2 \strokec2 // especialidad\cf4 \cb1 \strokec4 \
\cb3     \cf8 \strokec8 'B10'\cf4 \strokec4 , \cf2 \strokec2 // tiempoExperiencia\cf4 \cb1 \strokec4 \
\cb3     \cf8 \strokec8 'B12'\cf4 \strokec4 , \cf2 \strokec2 // distritoResidencia\cf4 \cb1 \strokec4 \
\cb3     \cf8 \strokec8 'B13'\cf4 \strokec4 , \cf2 \strokec2 // nivelIngles\cf4 \cb1 \strokec4 \
\cb3     \cf8 \strokec8 'B14'\cf4 \strokec4 , \cf2 \strokec2 // nivelExcel\cf4 \cb1 \strokec4 \
\cb3     \cf8 \strokec8 'B15'\cf4 \strokec4  \cf2 \strokec2 // expectativaSalarial\cf4 \cb1 \strokec4 \
\cb3   ];\cb1 \
\
\cb3   \cf2 \strokec2 // Update cells in the specified sheet with the submitted data\cf4 \cb1 \strokec4 \
\cb3   \cf5 \strokec5 for\cf4 \strokec4  (\cf5 \strokec5 var\cf4 \strokec4  \cf6 \strokec6 i\cf4 \strokec4  = \cf9 \strokec9 0\cf4 \strokec4 ; \cf6 \strokec6 i\cf4 \strokec4  < \cf6 \strokec6 data\cf4 \strokec4 .\cf6 \strokec6 length\cf4 \strokec4 ; \cf6 \strokec6 i\cf4 \strokec4 ++) \{\cb1 \
\cb3     \cf6 \strokec6 sheet\cf4 \strokec4 .\cf6 \strokec6 getRange\cf4 \strokec4 (\cf6 \strokec6 targetCellRanges\cf4 \strokec4 [\cf6 \strokec6 i\cf4 \strokec4 ]).\cf6 \strokec6 setValue\cf4 \strokec4 (\cf6 \strokec6 data\cf4 \strokec4 [\cf6 \strokec6 i\cf4 \strokec4 ][\cf9 \strokec9 0\cf4 \strokec4 ]);\cb1 \
\cb3   \}\cb1 \
\
\cb3   \cf2 \strokec2 // Return a success message\cf4 \cb1 \strokec4 \
\cb3   \cf5 \strokec5 return\cf4 \strokec4  \cf8 \strokec8 'Data updated successfully!'\cf4 \strokec4 ;\cb1 \
\cb3 \}\cb1 \
}
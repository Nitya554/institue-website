//PRACTICAL-16,Implement LCS problem.
//230450131006,Bhagat Mehjabin
#include <stdio.h>
#include <string.h>

int main() {
	char x[20], y[20],LCS[20];
    	int c[21][21], value[21][21];
    	int i, j, s1, s2, v1, v2;

    	printf("Enter the 1st string: ");
    	gets(x);
    	
    	printf("Enter the 2nd string: ");
    	gets(y);

    	s1 = strlen(x);
    	s2 = strlen(y);

    	for (i = 0; i <= s1; i++)
       	 c[i][0] = 0;
    	for (j = 0; j <= s2; j++)
       	 c[0][j] = 0;

    	
    	for (i = 1; i <= s1; i++) {
       	 for (j = 1; j <= s2; j++) {
            		if (x[i - 1] == y[j - 1]) {
                		c[i][j] = c[i - 1][j - 1] + 1;
                		value[i][j] = 2; // diagonal arrow
            		} 
			else
			{
                		v1 = c[i][j - 1];
                		v2 = c[i - 1][j];
                		if (v1 > v2) {
                    		c[i][j] = v1;
                    		value[i][j] = 0; // left arrow
                	} 
			else
			{
                    		c[i][j] = v2;
                    		value[i][j] = 1; // up arrow
                		}	
           		}
        	}
    	}

   	
   	printf("LCS table:\n");
    	for (i = 0; i <= s1; i++) {
        	for (j = 0; j <= s2; j++) {
            		printf("%d ", c[i][j]);
        	}
        	printf("\n");
    	}
	i = s1;
    	j = s2;
    	int k = 0;
    	while (i > 0 && j > 0) {
        	if (value[i][j] == 2) { // diagonal = match
            		LCS[k] = x[i - 1];
            		i--;
            		j--;
            		k++;
        	} 
		else if (value[i][j] == 0) { // left
            		j--;
        	} 
		else { // up
            		i--;
        	}
    	}

    	printf("\nLCS: ");
    	for (i = k - 1; i >= 0; i--) {
        	printf("%c", LCS[i]);
   	}
    	printf("\n");

    	return 0;
}

    	



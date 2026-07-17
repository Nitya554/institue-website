#include<stdio.h>
#include <sys/time.h>
int selectionsort(int a[],int n)
{
	int i,j,temp,min_index;
	for(i=0;i<5;i++)
	{
		min_index=i;
		for(j=i+1;j<n;j++)
		{
			if(a[j]<a[min_index])
			{
				min_index=j;
			}
		}
		temp=a[i];
		a[i]=a[min_index];
		a[min_index]=temp;
	}
}

int main()
{

       
	int a[5],i;
       struct timeval tt;
       struct timezone tz;
       long t1,t2;
	printf("enetr 5 elements: ");
	for(i=0;i<5;i++)
	{
		scanf("%d\n",&a[i]);
	}
	printf("your current array is: ");
	for(i=0;i<5;i++)
	{
		printf("%d\t",a[i]);
	}
	gettimeofday(&tt, &tz);
       t1 = tt.tv_usec;

	selectionsort(a,5);
	gettimeofday(&tt,&tz);
       t2 = tt.tv_usec;
       
	printf("\n\nyour sorted array is: ");
	for(i=0;i<5;i++)
	{
		printf("%d\t",a[i]);
	}
	return 0;
}
